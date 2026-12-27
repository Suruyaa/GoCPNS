<?php

namespace App\Services;

use App\Models\AttemptAnswer;
use App\Models\Question;
use App\Models\QuizAttempt;
use InvalidArgumentException;

class QuizScoringService
{
    public function __construct(
        private readonly GamificationService $gamificationService
    ) {}

    /**
     * Authoritative server-side scoring for a single question.
     * TWK/TIU/SKB: +5 correct, 0 wrong. TKP: 1-5 from tkp_scores.
     *
     * @return array{is_correct:bool,points_awarded:int,best_option:?string}
     */
    public function evaluateAnswer(Question $question, string $selectedOption): array
    {
        $selected = strtoupper(trim($selectedOption));

        if ($question->isTkp()) {
            $scores = is_array($question->tkp_scores) ? $question->tkp_scores : [];
            $normalizedScores = [];
            foreach ($scores as $key => $value) {
                $normalizedScores[strtoupper((string) $key)] = (int) $value;
            }

            $points = $normalizedScores[$selected] ?? 0;
            $maxScore = count($normalizedScores) > 0 ? max($normalizedScores) : 5;
            $isCorrect = $points > 0 && $points === $maxScore;

            return [
                'is_correct' => $isCorrect,
                'points_awarded' => $points,
                'best_option' => $question->bestOption(),
            ];
        }

        $correct = $question->correct_option !== null ? strtoupper(trim($question->correct_option)) : null;
        $isCorrect = $correct !== null && $selected === $correct;

        return [
            'is_correct' => $isCorrect,
            'points_awarded' => $isCorrect ? 5 : 0,
            'best_option' => $correct,
        ];
    }

    /**
     * Record an answer for an in-progress attempt.
     * Stage mode locks each question after first submission and returns immediate feedback.
     * Tryout CAT mode allows revising answers before finish and NEVER returns answer keys.
     *
     * @return array<string, mixed>
     */
    public function recordAnswer(QuizAttempt $attempt, Question $question, string $selectedOption): array
    {
        $allowedIds = array_map('intval', $attempt->question_ids ?? []);
        if (! in_array((int) $question->id, $allowedIds, true)) {
            throw new InvalidArgumentException('Soal tidak termasuk dalam sesi ini.');
        }

        $question->loadMissing('category');
        $selected = strtoupper(trim($selectedOption));
        $evaluation = $this->evaluateAnswer($question, $selected);

        $existing = AttemptAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->where('question_id', $question->id)
            ->first();

        if (! $attempt->isTryout()) {
            if ($existing !== null && $existing->selected_option !== null) {
                return [
                    'attempt_uuid' => $attempt->uuid,
                    'question_id' => $question->id,
                    'selected_option' => $existing->selected_option,
                    'already_answered' => true,
                    'is_correct' => (bool) $existing->is_correct,
                    'points_awarded' => (int) $existing->points_awarded,
                    'correct_option' => $question->bestOption(),
                    'tkp_scores' => $question->isTkp() ? $question->tkp_scores : null,
                    'explanation' => $question->explanation,
                    'current_combo' => (int) $attempt->current_combo,
                    'max_combo' => (int) $attempt->max_combo,
                    'xp_gained' => 0,
                    'answered_count' => $attempt->answers()->whereNotNull('selected_option')->count(),
                    'total_questions' => (int) $attempt->total_questions,
                ];
            }

            $answer = AttemptAnswer::updateOrCreate(
                [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'selected_option' => $selected,
                    'is_correct' => $evaluation['is_correct'],
                    'points_awarded' => $evaluation['points_awarded'],
                    'answered_at' => now(),
                ]
            );

            $currentCombo = $evaluation['is_correct'] ? ((int) $attempt->current_combo + 1) : 0;
            $maxCombo = max((int) $attempt->max_combo, $currentCombo);
            $xpGained = $this->gamificationService->calculateQuestionXp($evaluation['is_correct'], $currentCombo);

            $attempt->forceFill([
                'current_combo' => $currentCombo,
                'max_combo' => $maxCombo,
            ])->save();

            return [
                'attempt_uuid' => $attempt->uuid,
                'question_id' => $question->id,
                'selected_option' => $answer->selected_option,
                'already_answered' => false,
                'is_correct' => $evaluation['is_correct'],
                'points_awarded' => $evaluation['points_awarded'],
                'correct_option' => $evaluation['best_option'],
                'tkp_scores' => $question->isTkp() ? $question->tkp_scores : null,
                'explanation' => $question->explanation,
                'current_combo' => $currentCombo,
                'max_combo' => $maxCombo,
                'xp_gained' => $xpGained,
                'answered_count' => $attempt->answers()->whereNotNull('selected_option')->count(),
                'total_questions' => (int) $attempt->total_questions,
            ];
        }

        // Tryout CAT mode: allow updates until deadline/finish, NEVER leak keys or explanations.
        $answer = AttemptAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],
            [
                'selected_option' => $selected,
                'is_correct' => $evaluation['is_correct'],
                'points_awarded' => $evaluation['points_awarded'],
                'answered_at' => now(),
            ]
        );

        return [
            'attempt_uuid' => $attempt->uuid,
            'question_id' => $question->id,
            'selected_option' => $answer->selected_option,
            'is_flagged' => (bool) $answer->is_flagged,
            'saved' => true,
            'answered_count' => $attempt->answers()->whereNotNull('selected_option')->count(),
            'total_questions' => (int) $attempt->total_questions,
            'remaining_seconds' => $attempt->remainingSeconds(),
        ];
    }

    /**
     * Compute authoritative attempt score totals from persisted attempt_answers.
     *
     * @return array{total_questions:int,answered_count:int,unanswered_count:int,correct_count:int,score_twk:int,score_tiu:int,score_tkp:int,score_skb:int,score_total:int,max_combo:int,stars:int,accuracy_percent:int}
     */
    public function summarizeAttempt(QuizAttempt $attempt): array
    {
        $answers = $attempt->answers()
            ->with(['question.category'])
            ->orderBy('answered_at')
            ->orderBy('id')
            ->get();

        $totalQuestions = max((int) $attempt->total_questions, count($attempt->question_ids ?? []));
        $answeredCount = 0;
        $correctCount = 0;
        $scoreTwk = 0;
        $scoreTiu = 0;
        $scoreTkp = 0;
        $scoreSkb = 0;
        $runningCombo = 0;
        $computedMaxCombo = (int) $attempt->max_combo;

        foreach ($answers as $answer) {
            if ($answer->selected_option === null) {
                continue;
            }

            $answeredCount++;
            $question = $answer->question;
            $categorySlug = $question?->category?->slug ?? '';
            $points = (int) $answer->points_awarded;

            if ($answer->is_correct) {
                $correctCount++;
                $runningCombo++;
                $computedMaxCombo = max($computedMaxCombo, $runningCombo);
            } else {
                $runningCombo = 0;
            }

            match ($categorySlug) {
                'twk' => $scoreTwk += $points,
                'tiu' => $scoreTiu += $points,
                'tkp' => $scoreTkp += $points,
                'skb' => $scoreSkb += $points,
                default => null,
            };
        }

        $scoreTotal = $scoreTwk + $scoreTiu + $scoreTkp + $scoreSkb;
        $maxPossible = max(1, $totalQuestions * 5);
        $scoreRatio = ($scoreTotal / $maxPossible) * 100;
        $accuracyPercent = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;

        $stars = 0;
        if ($scoreRatio >= 80) {
            $stars = 3;
        } elseif ($scoreRatio >= 60) {
            $stars = 2;
        } elseif ($scoreRatio >= 40 || $correctCount > 0) {
            $stars = 1;
        }

        return [
            'total_questions' => $totalQuestions,
            'answered_count' => $answeredCount,
            'unanswered_count' => max(0, $totalQuestions - $answeredCount),
            'correct_count' => $correctCount,
            'score_twk' => $scoreTwk,
            'score_tiu' => $scoreTiu,
            'score_tkp' => $scoreTkp,
            'score_skb' => $scoreSkb,
            'score_total' => $scoreTotal,
            'max_combo' => $computedMaxCombo,
            'stars' => $stars,
            'accuracy_percent' => $accuracyPercent,
        ];
    }
}

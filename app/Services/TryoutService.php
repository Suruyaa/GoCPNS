<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TryoutService
{
    public const TARGET_TWK = 30;
    public const TARGET_TIU = 35;
    public const TARGET_TKP = 45;
    public const DURATION_MINUTES = 100;
    public const GRACE_SECONDS = 15;

    public const PASSING_TWK = 65;
    public const PASSING_TIU = 80;
    public const PASSING_TKP = 166;

    public const MAX_SCORE_TWK = 150;
    public const MAX_SCORE_TIU = 175;
    public const MAX_SCORE_TKP = 225;
    public const MAX_SCORE_TOTAL = 550;

    public function __construct(
        private readonly QuizScoringService $scoringService,
        private readonly GamificationService $gamificationService
    ) {}

    /**
     * Create an official CAT BKN Tryout attempt (30 TWK, 35 TIU, 45 TKP = 110 questions, 100 minutes).
     * Gracefully scales if a minimal test database has fewer questions while strictly enforcing 30/35/45 when pool allows.
     */
    public function startTryout(?User $user, ?string $guestTokenHash): QuizAttempt
    {
        $targets = [
            'twk' => self::TARGET_TWK,
            'tiu' => self::TARGET_TIU,
            'tkp' => self::TARGET_TKP,
        ];

        $categories = Category::query()
            ->whereIn('slug', array_keys($targets))
            ->get()
            ->keyBy('slug');

        $selectedIds = [];

        foreach ($targets as $slug => $targetCount) {
            $category = $categories->get($slug);
            if ($category === null) {
                continue;
            }

            $poolIds = Question::query()
                ->published()
                ->where('category_id', $category->id)
                ->where('is_tryout_pool', true)
                ->inRandomOrder()
                ->limit($targetCount)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (count($poolIds) < $targetCount) {
                $remaining = $targetCount - count($poolIds);
                $fallbackIds = Question::query()
                    ->published()
                    ->where('category_id', $category->id)
                    ->when(count($poolIds) > 0, fn ($q) => $q->whereNotIn('id', $poolIds))
                    ->inRandomOrder()
                    ->limit($remaining)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                $poolIds = array_merge($poolIds, $fallbackIds);
            }

            $selectedIds = array_merge($selectedIds, $poolIds);
        }

        if (count($selectedIds) === 0) {
            throw new RuntimeException('Bank soal Tryout CAT belum tersedia.');
        }

        $startedAt = now();

        return QuizAttempt::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $user?->id,
            'guest_token_hash' => $user === null ? $guestTokenHash : null,
            'mode' => QuizAttempt::MODE_TRYOUT,
            'topic_id' => null,
            'question_ids' => array_values($selectedIds),
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
            'started_at' => $startedAt,
            'expires_at' => $startedAt->copy()->addMinutes(self::DURATION_MINUTES),
            'total_questions' => count($selectedIds),
        ]);
    }

    public function isWithinDeadline(QuizAttempt $attempt): bool
    {
        if ($attempt->expires_at === null) {
            return true;
        }

        return now()->lte($attempt->expires_at->copy()->addSeconds(self::GRACE_SECONDS));
    }

    /**
     * Official BKN Passing Grade SKD (Jalur Umum): TWK >= 65, TIU >= 80, TKP >= 166.
     *
     * @return array{passed:bool,twk:array{score:int,passing_grade:int,max:int,passed:bool},tiu:array{score:int,passing_grade:int,max:int,passed:bool},tkp:array{score:int,passing_grade:int,max:int,passed:bool},total:int,max_total:int}
     */
    public function evaluatePassingGrade(int $scoreTwk, int $scoreTiu, int $scoreTkp): array
    {
        $twkPassed = $scoreTwk >= self::PASSING_TWK;
        $tiuPassed = $scoreTiu >= self::PASSING_TIU;
        $tkpPassed = $scoreTkp >= self::PASSING_TKP;

        return [
            'passed' => $twkPassed && $tiuPassed && $tkpPassed,
            'twk' => [
                'score' => $scoreTwk,
                'passing_grade' => self::PASSING_TWK,
                'max' => self::MAX_SCORE_TWK,
                'passed' => $twkPassed,
            ],
            'tiu' => [
                'score' => $scoreTiu,
                'passing_grade' => self::PASSING_TIU,
                'max' => self::MAX_SCORE_TIU,
                'passed' => $tiuPassed,
            ],
            'tkp' => [
                'score' => $scoreTkp,
                'passing_grade' => self::PASSING_TKP,
                'max' => self::MAX_SCORE_TKP,
                'passed' => $tkpPassed,
            ],
            'total' => $scoreTwk + $scoreTiu + $scoreTkp,
            'max_total' => self::MAX_SCORE_TOTAL,
        ];
    }

    /**
     * Finalize either a stage or tryout attempt idempotently inside a transaction.
     *
     * @return array{attempt:QuizAttempt,summary:array<string,mixed>,passing_grade:?array<string,mixed>,rewards:?array<string,mixed>}
     */
    public function finalizeAttempt(QuizAttempt $attempt, bool $isExpired = false): array
    {
        return DB::transaction(function () use ($attempt, $isExpired): array {
            /** @var QuizAttempt $locked */
            $locked = QuizAttempt::query()->whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if ($locked->isCompleted()) {
                $summary = $this->scoringService->summarizeAttempt($locked);

                return [
                    'attempt' => $locked,
                    'summary' => $summary,
                    'passing_grade' => $locked->isTryout()
                        ? $this->evaluatePassingGrade((int) $locked->score_twk, (int) $locked->score_tiu, (int) $locked->score_tkp)
                        : null,
                    'rewards' => null,
                ];
            }

            $summary = $this->scoringService->summarizeAttempt($locked);
            $passingGrade = null;
            $passed = false;

            if ($locked->isTryout()) {
                $passingGrade = $this->evaluatePassingGrade(
                    $summary['score_twk'],
                    $summary['score_tiu'],
                    $summary['score_tkp']
                );
                $passed = $passingGrade['passed'];
                $xpEarned = $this->gamificationService->calculateTryoutAttemptXp($passed);
                $stars = $passed ? 3 : ($summary['score_total'] >= 280 ? 2 : ($summary['answered_count'] > 0 ? 1 : 0));
            } else {
                $stars = $summary['stars'];
                $xpEarned = $this->gamificationService->calculateStageAttemptXp($locked, $stars);
            }

            $expiredFlag = $isExpired || ($locked->isTryout() && ! $this->isWithinDeadline($locked));

            $locked->forceFill([
                'status' => $expiredFlag ? QuizAttempt::STATUS_EXPIRED : QuizAttempt::STATUS_COMPLETED,
                'completed_at' => now(),
                'total_questions' => $summary['total_questions'],
                'correct_count' => $summary['correct_count'],
                'score_twk' => $summary['score_twk'],
                'score_tiu' => $summary['score_tiu'],
                'score_tkp' => $summary['score_tkp'],
                'score_total' => $summary['score_total'],
                'passed_passing_grade' => $passed,
                'max_combo' => $summary['max_combo'],
                'xp_earned' => $xpEarned,
                'stars' => $stars,
            ])->save();

            $rewards = null;
            if ($locked->user_id !== null) {
                $user = User::query()->whereKey($locked->user_id)->lockForUpdate()->first();
                if ($user !== null) {
                    $rewards = $this->gamificationService->applyAttemptRewards($user, $locked);
                }
            }

            return [
                'attempt' => $locked->fresh(),
                'summary' => $summary,
                'passing_grade' => $passingGrade,
                'rewards' => $rewards,
            ];
        });
    }
}

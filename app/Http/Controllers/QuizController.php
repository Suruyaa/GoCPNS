<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitAnswerRequest;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\StudyMaterial;
use App\Models\Topic;
use App\Services\GamificationService;
use App\Services\QuizScoringService;
use App\Services\SeoSchemaService;
use App\Services\TryoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use InvalidArgumentException;

class QuizController extends Controller
{
    public function __construct(
        private readonly QuizScoringService $scoringService,
        private readonly GamificationService $gamificationService,
        private readonly TryoutService $tryoutService,
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function topicLanding(Request $request, Category $category, Topic $topic): View
    {
        abort_unless($topic->is_published && (int) $topic->category_id === (int) $category->id, 404);

        $questionCount = $topic->questions()->published()->count();
        $relatedMaterials = StudyMaterial::query()
            ->published()
            ->where(function ($query) use ($category, $topic): void {
                $query->where('topic_id', $topic->id)
                    ->orWhere('category_id', $category->id);
            })
            ->with('category')
            ->orderByRaw('CASE WHEN topic_id = ? THEN 0 ELSE 1 END', [$topic->id])
            ->limit(4)
            ->get();

        $siblingTopics = $category->topics()
            ->published()
            ->withCount(['questions' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('stage_number')
            ->get();

        $completedStars = $this->completedTopicStars($request);
        $bestStars = $completedStars[$topic->id] ?? 0;

        $categoryUrl = match ($category->slug) {
            'twk' => route('category.twk'),
            'tiu' => route('category.tiu'),
            'tkp' => route('category.tkp'),
            'skb' => route('category.skb'),
            default => route('category.show', $category),
        };

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => $category->short_name, 'name' => $category->short_name, 'url' => $categoryUrl],
            ['label' => $topic->name, 'name' => $topic->name, 'url' => route('quiz.topic', [$category, $topic])],
        ];

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->quiz(
                'Latihan ' . $topic->name . ' (' . $category->short_name . ' CPNS)',
                $topic->seo_description,
                route('quiz.topic', [$category, $topic]),
                $topic->name,
                $questionCount
            ),
        ];

        return view('pages.quiz-topic', array_merge(
            $this->seoMeta(
                $topic->seo_title,
                $topic->seo_description,
                route('quiz.topic', [$category, $topic])
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'category' => $category,
                'topic' => $topic,
                'questionCount' => $questionCount,
                'bestStars' => $bestStars,
                'relatedMaterials' => $relatedMaterials,
                'siblingTopics' => $siblingTopics,
                'completedTopicStars' => $completedStars,
            ]
        ));
    }

    public function startStage(Request $request, Category $category, Topic $topic): RedirectResponse
    {
        abort_unless($topic->is_published && (int) $topic->category_id === (int) $category->id, 404);

        $questionIds = Question::query()
            ->published()
            ->where('topic_id', $topic->id)
            ->inRandomOrder()
            ->limit(10)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($questionIds) === 0) {
            return redirect()
                ->route('quiz.topic', [$category, $topic])
                ->with('error', 'Soal untuk topik ini sedang disiapkan.');
        }

        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');

        $attempt = QuizAttempt::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $user?->id,
            'guest_token_hash' => $user === null ? $guestTokenHash : null,
            'mode' => QuizAttempt::MODE_STAGE,
            'topic_id' => $topic->id,
            'question_ids' => $questionIds,
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
            'started_at' => now(),
            'expires_at' => null,
            'total_questions' => count($questionIds),
        ]);

        return redirect()->route('quiz.play', $attempt);
    }

    public function play(QuizAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isTryout()) {
            return redirect()->route('tryout.arena', $attempt);
        }

        if ($attempt->isCompleted()) {
            return redirect()->route('quiz.result', $attempt);
        }

        $attempt->load(['topic.category', 'answers']);
        $questionIds = array_map('intval', $attempt->question_ids ?? []);

        $questionsById = Question::query()
            ->with(['category', 'topic'])
            ->whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $questionsPayload = [];
        foreach ($questionIds as $qid) {
            $question = $questionsById->get($qid);
            if ($question !== null) {
                $questionsPayload[] = $question->publicPayload();
            }
        }

        // Only reveal feedback for questions ALREADY answered in this stage attempt.
        $existingAnswers = [];
        foreach ($attempt->answers as $answer) {
            if ($answer->selected_option === null) {
                continue;
            }
            $question = $questionsById->get($answer->question_id);
            if ($question === null) {
                continue;
            }

            $existingAnswers[(string) $answer->question_id] = [
                'selected_option' => $answer->selected_option,
                'is_correct' => (bool) $answer->is_correct,
                'points_awarded' => (int) $answer->points_awarded,
                'correct_option' => $question->bestOption(),
                'tkp_scores' => $question->isTkp() ? $question->tkp_scores : null,
                'explanation' => $question->explanation,
            ];
        }

        $initialXp = $this->gamificationService->calculateStageAttemptXp($attempt, 0);
        $topicName = $attempt->topic?->name ?? 'Latihan Stage';

        return view('pages.quiz-play', array_merge(
            $this->seoMeta(
                'Arena Latihan: ' . $topicName . ' | GoCPNS',
                'Kerjakan soal latihan ' . $topicName . ' dengan pembahasan instan dan sistem combo XP GoCPNS.',
                route('quiz.play', $attempt),
                'website',
                'noindex, nofollow'
            ),
            [
                'attempt' => $attempt,
                'topic' => $attempt->topic,
                'category' => $attempt->topic?->category,
                'questionsPayload' => $questionsPayload,
                'existingAnswers' => $existingAnswers,
                'initialCombo' => (int) $attempt->current_combo,
                'initialXp' => $initialXp,
            ]
        ));
    }

    public function submitAnswer(SubmitAnswerRequest $request, QuizAttempt $attempt): JsonResponse
    {
        Gate::authorize('answer', $attempt);

        if ($attempt->isCompleted()) {
            $redirectUrl = $attempt->isTryout()
                ? route('tryout.result', $attempt)
                : route('quiz.result', $attempt);

            return response()->json([
                'message' => 'Sesi ini sudah selesai dan tidak dapat diubah.',
                'redirect_url' => $redirectUrl,
            ], 422);
        }

        if ($attempt->isTryout() && ! $this->tryoutService->isWithinDeadline($attempt)) {
            $this->tryoutService->finalizeAttempt($attempt, true);

            return response()->json([
                'message' => 'Waktu Tryout CAT telah habis. Jawaban otomatis dikunci.',
                'expired' => true,
                'redirect_url' => route('tryout.result', $attempt),
            ], 422);
        }

        $validated = $request->validated();
        $question = Question::query()->with('category')->findOrFail($validated['question_id']);

        try {
            $result = $this->scoringService->recordAnswer($attempt, $question, $validated['selected_option']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (! $attempt->isTryout()) {
            $result['xp_awarded'] = $result['xp_gained'];
            $result['session_xp'] = $this->gamificationService->calculateStageAttemptXp($attempt, 0);
        }

        return response()->json($result);
    }

    public function finishAttempt(Request $request, QuizAttempt $attempt): JsonResponse|RedirectResponse
    {
        Gate::authorize('finish', $attempt);

        $isAutoTimeout = (bool) $request->boolean('auto_timeout', false);
        $finalized = $this->tryoutService->finalizeAttempt($attempt, $isAutoTimeout);

        /** @var QuizAttempt $finishedAttempt */
        $finishedAttempt = $finalized['attempt'];
        $redirectUrl = $finishedAttempt->isTryout()
            ? route('tryout.result', $finishedAttempt)
            : route('quiz.result', $finishedAttempt);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'attempt_uuid' => $finishedAttempt->uuid,
                'status' => $finishedAttempt->status,
                'redirect_url' => $redirectUrl,
                'score_total' => (int) $finishedAttempt->score_total,
                'correct_count' => (int) $finishedAttempt->correct_count,
                'total_questions' => (int) $finishedAttempt->total_questions,
                'xp_earned' => (int) $finishedAttempt->xp_earned,
                'stars' => (int) $finishedAttempt->stars,
                'passed_passing_grade' => (bool) $finishedAttempt->passed_passing_grade,
                'passing_grade' => $finalized['passing_grade'],
                'rewards' => $finalized['rewards'],
            ]);
        }

        return redirect()->to($redirectUrl);
    }

    public function result(QuizAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isTryout()) {
            return redirect()->route('tryout.result', $attempt);
        }

        if (! $attempt->isCompleted()) {
            $finalized = $this->tryoutService->finalizeAttempt($attempt);
            $attempt = $finalized['attempt'];
        }

        $attempt->load(['topic.category', 'answers']);
        $summary = $this->scoringService->summarizeAttempt($attempt);

        $questionIds = array_map('intval', $attempt->question_ids ?? []);
        $questionsById = Question::query()
            ->with(['category', 'topic'])
            ->whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $answersByQuestion = $attempt->answers->keyBy('question_id');
        $reviewItems = [];

        foreach ($questionIds as $index => $qid) {
            $question = $questionsById->get($qid);
            if ($question === null) {
                continue;
            }
            $answer = $answersByQuestion->get($qid);

            $reviewItems[] = [
                'number' => $index + 1,
                'question' => $question,
                'selected_option' => $answer?->selected_option,
                'correct_option' => $question->bestOption(),
                'tkp_scores' => $question->isTkp() ? $question->tkp_scores : null,
                'explanation' => $question->explanation,
                'is_correct' => (bool) ($answer?->is_correct ?? false),
                'points_awarded' => (int) ($answer?->points_awarded ?? 0),
                'is_tkp' => $question->isTkp(),
            ];
        }

        $nextTopic = null;
        if ($attempt->topic !== null) {
            $nextTopic = Topic::query()
                ->published()
                ->where('category_id', $attempt->topic->category_id)
                ->where('stage_number', '>', $attempt->topic->stage_number)
                ->orderBy('stage_number')
                ->first();
        }

        $topicName = $attempt->topic?->name ?? 'Stage Latihan';

        return view('pages.quiz-result', array_merge(
            $this->seoMeta(
                'Hasil Latihan: ' . $topicName . ' | GoCPNS',
                'Ringkasan skor, bintang, XP, dan pembahasan lengkap sesi latihan ' . $topicName . ' di GoCPNS.',
                route('quiz.result', $attempt),
                'website',
                'noindex, nofollow'
            ),
            [
                'attempt' => $attempt,
                'topic' => $attempt->topic,
                'category' => $attempt->topic?->category,
                'summary' => $summary,
                'reviewItems' => $reviewItems,
                'nextTopic' => $nextTopic,
            ]
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleFlagRequest;
use App\Models\AttemptAnswer;
use App\Models\Faq;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Services\QuizScoringService;
use App\Services\SeoSchemaService;
use App\Services\TryoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class TryoutController extends Controller
{
    public function __construct(
        private readonly TryoutService $tryoutService,
        private readonly QuizScoringService $scoringService,
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function lobby(Request $request): View
    {
        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');

        $recentTryouts = QuizAttempt::query()
            ->where('mode', QuizAttempt::MODE_TRYOUT)
            ->when(
                $user !== null,
                fn ($q) => $q->where('user_id', $user->id),
                fn ($q) => is_string($guestTokenHash) && $guestTokenHash !== ''
                    ? $q->whereNull('user_id')->where('guest_token_hash', $guestTokenHash)
                    : $q->whereRaw('1 = 0')
            )
            ->latest('started_at')
            ->limit(5)
            ->get();

        $activeTryout = $recentTryouts->first(
            fn (QuizAttempt $attempt) => ! $attempt->isCompleted() && $this->tryoutService->isWithinDeadline($attempt)
        );

        $faqs = Faq::query()
            ->where('page_key', 'tryout')
            ->orderBy('sort_order')
            ->get();

        $tryoutSpecs = [
            'total_questions' => TryoutService::TARGET_TWK + TryoutService::TARGET_TIU + TryoutService::TARGET_TKP,
            'duration_minutes' => TryoutService::DURATION_MINUTES,
            'composition' => [
                ['short' => 'TWK', 'name' => 'Tes Wawasan Kebangsaan', 'count' => TryoutService::TARGET_TWK, 'passing_grade' => TryoutService::PASSING_TWK, 'max_score' => TryoutService::MAX_SCORE_TWK],
                ['short' => 'TIU', 'name' => 'Tes Intelegensia Umum', 'count' => TryoutService::TARGET_TIU, 'passing_grade' => TryoutService::PASSING_TIU, 'max_score' => TryoutService::MAX_SCORE_TIU],
                ['short' => 'TKP', 'name' => 'Tes Karakteristik Pribadi', 'count' => TryoutService::TARGET_TKP, 'passing_grade' => TryoutService::PASSING_TKP, 'max_score' => TryoutService::MAX_SCORE_TKP],
            ],
        ];

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Tryout CAT CPNS', 'name' => 'Tryout CAT CPNS', 'url' => route('tryout.lobby')],
        ];

        $schemas = array_values(array_filter([
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->quiz(
                'Simulasi Tryout CAT BKN CPNS 110 Soal',
                'Simulasi Tryout CAT SKD CPNS resmi BKN berisi 30 TWK, 35 TIU, dan 45 TKP dengan durasi 100 menit serta evaluasi Passing Grade otomatis.',
                route('tryout.lobby'),
                'Tryout CAT SKD CPNS BKN',
                110
            ),
            $this->seoSchema->faqPage($faqs),
        ]));

        return view('pages.tryout-lobby', array_merge(
            $this->seoMeta(
                'Simulasi Tryout CAT CPNS 110 Soal BKN Gratis | GoCPNS',
                'Uji kesiapan SKD CPNS dengan simulasi Tryout CAT BKN 110 soal (30 TWK, 35 TIU, 45 TKP), timer 100 menit terverifikasi server, dan cek Passing Grade.',
                route('tryout.lobby')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'tryoutSpecs' => $tryoutSpecs,
                'recentTryouts' => $recentTryouts,
                'activeTryout' => $activeTryout,
                'faqs' => $faqs,
            ]
        ));
    }

    public function start(Request $request): RedirectResponse
    {
        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');

        try {
            $attempt = $this->tryoutService->startTryout($user, is_string($guestTokenHash) ? $guestTokenHash : null);
        } catch (RuntimeException $e) {
            return redirect()
                ->route('tryout.lobby')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('tryout.arena', $attempt);
    }

    public function arena(QuizAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('view', $attempt);

        if (! $attempt->isTryout()) {
            return redirect()->route('quiz.play', $attempt);
        }

        if ($attempt->isCompleted()) {
            return redirect()->route('tryout.result', $attempt);
        }

        if (! $this->tryoutService->isWithinDeadline($attempt)) {
            $this->tryoutService->finalizeAttempt($attempt, true);

            return redirect()->route('tryout.result', $attempt);
        }

        $attempt->load('answers');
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

        $existingAnswers = [];
        $existingFlags = [];
        foreach ($attempt->answers as $answer) {
            if ($answer->selected_option !== null) {
                $existingAnswers[(string) $answer->question_id] = $answer->selected_option;
            }
            if ($answer->is_flagged) {
                $existingFlags[(string) $answer->question_id] = true;
            }
        }

        return view('pages.tryout-arena', array_merge(
            $this->seoMeta(
                'Arena Simulasi Tryout CAT BKN | GoCPNS',
                'Arena ujian simulasi CAT BKN 110 soal dengan waktu 100 menit.',
                route('tryout.arena', $attempt),
                'website',
                'noindex, nofollow'
            ),
            [
                'attempt' => $attempt,
                'questionsPayload' => $questionsPayload,
                'existingAnswers' => $existingAnswers,
                'existingFlags' => $existingFlags,
                'remainingSeconds' => $attempt->remainingSeconds() ?? 0,
            ]
        ));
    }

    public function toggleFlag(ToggleFlagRequest $request, QuizAttempt $attempt): JsonResponse
    {
        Gate::authorize('flag', $attempt);

        if ($attempt->isCompleted()) {
            return response()->json([
                'message' => 'Sesi Tryout sudah selesai.',
                'redirect_url' => route('tryout.result', $attempt),
            ], 422);
        }

        if ($attempt->isTryout() && ! $this->tryoutService->isWithinDeadline($attempt)) {
            $this->tryoutService->finalizeAttempt($attempt, true);

            return response()->json([
                'message' => 'Waktu Tryout CAT telah habis.',
                'expired' => true,
                'redirect_url' => route('tryout.result', $attempt),
            ], 422);
        }

        $validated = $request->validated();
        $questionId = (int) $validated['question_id'];
        $allowedIds = array_map('intval', $attempt->question_ids ?? []);

        if (! in_array($questionId, $allowedIds, true)) {
            return response()->json(['message' => 'Soal tidak termasuk dalam sesi Tryout ini.'], 422);
        }

        $existing = AttemptAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->where('question_id', $questionId)
            ->first();

        $nextFlag = array_key_exists('is_flagged', $validated) && $validated['is_flagged'] !== null
            ? (bool) $validated['is_flagged']
            : ! (bool) ($existing?->is_flagged ?? false);

        $answer = AttemptAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
            ],
            [
                'is_flagged' => $nextFlag,
            ]
        );

        return response()->json([
            'attempt_uuid' => $attempt->uuid,
            'question_id' => $questionId,
            'is_flagged' => (bool) $answer->is_flagged,
        ]);
    }

    public function result(QuizAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('view', $attempt);

        if (! $attempt->isTryout()) {
            return redirect()->route('quiz.result', $attempt);
        }

        if (! $attempt->isCompleted()) {
            $finalized = $this->tryoutService->finalizeAttempt($attempt);
            $attempt = $finalized['attempt'];
        }

        $attempt->load('answers');
        $summary = $this->scoringService->summarizeAttempt($attempt);
        $passingGrade = $this->tryoutService->evaluatePassingGrade(
            (int) $attempt->score_twk,
            (int) $attempt->score_tiu,
            (int) $attempt->score_tkp
        );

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
                'category_slug' => $question->category?->slug ?? '',
                'category_short' => $question->category?->short_name ?? '',
                'selected_option' => $answer?->selected_option,
                'correct_option' => $question->bestOption(),
                'tkp_scores' => $question->isTkp() ? $question->tkp_scores : null,
                'explanation' => $question->explanation,
                'is_correct' => (bool) ($answer?->is_correct ?? false),
                'is_flagged' => (bool) ($answer?->is_flagged ?? false),
                'points_awarded' => (int) ($answer?->points_awarded ?? 0),
                'is_tkp' => $question->isTkp(),
            ];
        }

        return view('pages.tryout-result', array_merge(
            $this->seoMeta(
                'Hasil Tryout CAT BKN: Skor ' . $attempt->score_total . ' | GoCPNS',
                'Laporan evaluasi Passing Grade BKN (TWK, TIU, TKP) dan pembahasan lengkap 110 soal Tryout CAT GoCPNS.',
                route('tryout.result', $attempt),
                'website',
                'noindex, nofollow'
            ),
            [
                'attempt' => $attempt,
                'summary' => $summary,
                'passingGrade' => $passingGrade,
                'reviewItems' => $reviewItems,
            ]
        ));
    }
}

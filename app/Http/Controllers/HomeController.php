<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\LibraryResource;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\StudyMaterial;
use App\Models\Topic;
use App\Models\User;
use App\Services\SeoSchemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount([
                'topics' => fn ($q) => $q->where('is_published', true),
                'questions' => fn ($q) => $q->where('is_published', true),
                'studyMaterials' => fn ($q) => $q->where('is_published', true),
            ])
            ->orderBy('sort_order')
            ->get();

        $featuredTopics = Topic::query()
            ->published()
            ->with('category')
            ->withCount(['questions' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('stage_number')
            ->limit(6)
            ->get();

        $featuredMaterials = StudyMaterial::query()
            ->published()
            ->with('category')
            ->latest('id')
            ->limit(4)
            ->get();

        $featuredResources = LibraryResource::query()
            ->published()
            ->whereIn('format_type', ['pdf', 'video', 'document', 'slide'])
            ->latest('id')
            ->limit(6)
            ->get();

        $faqs = Faq::query()
            ->where('page_key', 'home')
            ->orderBy('sort_order')
            ->get();

        $topPlayers = User::query()
            ->orderByDesc('xp')
            ->orderByDesc('current_streak')
            ->limit(5)
            ->get(['id', 'name', 'username', 'xp', 'level', 'rank_title', 'current_streak']);

        $stats = [
            'questions' => Question::query()->published()->count(),
            'topics' => Topic::query()->published()->count(),
            'materials' => StudyMaterial::query()->published()->count(),
            'library_resources' => LibraryResource::query()->published()->count(),
            'attempts_total' => QuizAttempt::query()->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])->count(),
        ];

        $user = $request->user();
        $currentPlayer = $user !== null
            ? array_merge(['is_guest' => false, 'name' => $user->name, 'current_streak' => (int) $user->current_streak], $user->xpProgress())
            : [
                'is_guest' => true,
                'name' => 'Pejuang Tamu',
                'level' => 1,
                'rank_title' => 'Calon Pejuang',
                'current_xp' => 0,
                'level_floor_xp' => 0,
                'next_level_xp' => 250,
                'xp_in_level' => 0,
                'xp_needed' => 250,
                'progress_percent' => 0,
                'current_streak' => 0,
            ];

        $schemas = array_values(array_filter([
            $this->seoSchema->webSite(),
            $this->seoSchema->organization(),
            $this->seoSchema->faqPage($faqs),
        ]));

        return view('pages.home', array_merge(
            $this->seoMeta(
                'GoCPNS: Latihan Soal CPNS, Tryout CAT BKN & Arsip Belajar',
                'Latihan soal TWK, TIU, TKP, dan SKB bergaya game taktil lengkap dengan simulasi Tryout CAT BKN 110 soal, pembahasan tuntas, dan arsip belajar CPNS.',
                route('home')
            ),
            [
                'schemas' => $schemas,
                'categories' => $categories,
                'featuredTopics' => $featuredTopics,
                'featuredMaterials' => $featuredMaterials,
                'featuredResources' => $featuredResources,
                'stats' => $stats,
                'faqs' => $faqs,
                'topPlayers' => $topPlayers,
                'currentPlayer' => $currentPlayer,
                'completedTopicStars' => $this->completedTopicStars($request),
            ]
        ));
    }

    public function passingGrade(): View
    {
        $faqs = Faq::query()
            ->where('page_key', 'passing-grade')
            ->orderBy('sort_order')
            ->get();

        $passingGrades = [
            'twk' => [
                'slug' => 'twk',
                'short' => 'TWK',
                'name' => 'Tes Wawasan Kebangsaan',
                'questions' => 30,
                'passing_grade' => 65,
                'max_score' => 150,
                'scoring' => 'Benar +5, Salah 0, Kosong 0',
                'accent_hex' => '#1E3A5F',
            ],
            'tiu' => [
                'slug' => 'tiu',
                'short' => 'TIU',
                'name' => 'Tes Intelegensia Umum',
                'questions' => 35,
                'passing_grade' => 80,
                'max_score' => 175,
                'scoring' => 'Benar +5, Salah 0, Kosong 0',
                'accent_hex' => '#D99B16',
            ],
            'tkp' => [
                'slug' => 'tkp',
                'short' => 'TKP',
                'name' => 'Tes Karakteristik Pribadi',
                'questions' => 45,
                'passing_grade' => 166,
                'max_score' => 225,
                'scoring' => 'Skala bobot 1 sampai 5, Kosong 0',
                'accent_hex' => '#15803D',
            ],
        ];

        $specialPaths = [
            [
                'path' => 'Kebutuhan Umum',
                'twk' => '65',
                'tiu' => '80',
                'tkp' => '166',
                'total_min' => '311 (wajib lulus ketiganya)',
            ],
            [
                'path' => 'Lulusan Terbaik (Cumlaude) & Diaspora',
                'twk' => 'Tanpa batas minimal',
                'tiu' => '85',
                'tkp' => 'Tanpa batas minimal',
                'total_min' => '311',
            ],
            [
                'path' => 'Penyandang Disabilitas',
                'twk' => 'Tanpa batas minimal',
                'tiu' => '60',
                'tkp' => 'Tanpa batas minimal',
                'total_min' => '286',
            ],
            [
                'path' => 'Putra/Putri Papua',
                'twk' => 'Tanpa batas minimal',
                'tiu' => '60',
                'tkp' => 'Tanpa batas minimal',
                'total_min' => '286',
            ],
        ];

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Passing Grade CPNS', 'name' => 'Passing Grade CPNS', 'url' => route('passing-grade')],
        ];

        $schemas = array_values(array_filter([
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->faqPage($faqs),
        ]));

        return view('pages.passing-grade', array_merge(
            $this->seoMeta(
                'Passing Grade CPNS SKD BKN Terbaru & Kalkulator Skor | GoCPNS',
                'Panduan lengkap ambang batas Passing Grade SKD CPNS resmi BKN (TWK 65, TIU 80, TKP 166), jalur khusus, dan kalkulator kelulusan interaktif.',
                route('passing-grade')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'passingGrades' => $passingGrades,
                'specialPaths' => $specialPaths,
                'faqs' => $faqs,
            ]
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\LibraryResource;
use App\Models\StudyMaterial;
use App\Services\SeoSchemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function questMap(Request $request): View
    {
        $categories = Category::query()
            ->with([
                'topics' => fn ($q) => $q->where('is_published', true)
                    ->withCount(['questions' => fn ($qq) => $qq->where('is_published', true)])
                    ->orderBy('stage_number'),
            ])
            ->orderBy('sort_order')
            ->get();

        $activeCategory = $request->query('kategori');
        if (! is_string($activeCategory) || ! $categories->contains('slug', $activeCategory)) {
            $activeCategory = null;
        }

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Peta Misi CPNS', 'name' => 'Peta Misi CPNS', 'url' => route('quest-map')],
        ];

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->learningResource(
                'Peta Misi Latihan CPNS GoCPNS',
                'Jalur belajar bertahap TWK, TIU, TKP, dan SKB dengan target bintang dan XP untuk persiapan seleksi CPNS.',
                route('quest-map'),
                'Interactive Quest Map'
            ),
        ];

        return view('pages.quest-map', array_merge(
            $this->seoMeta(
                'Peta Misi Latihan CPNS: Stage TWK, TIU, TKP & SKB | GoCPNS',
                'Taklukkan peta misi latihan CPNS bertahap dari dasar hingga HOTS. Kumpulkan bintang, combo streak, dan XP di setiap topik TWK, TIU, TKP, dan SKB.',
                route('quest-map')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'categories' => $categories,
                'activeCategory' => $activeCategory,
                'completedTopicStars' => $this->completedTopicStars($request),
            ]
        ));
    }

    public function show(Request $request, Category|string $category): View
    {
        $categoryModel = $category instanceof Category
            ? $category
            : Category::query()->where('slug', $category)->firstOrFail();

        $categoryModel->loadCount([
            'topics' => fn ($q) => $q->where('is_published', true),
            'questions' => fn ($q) => $q->where('is_published', true),
            'studyMaterials' => fn ($q) => $q->where('is_published', true),
        ]);

        $topics = $categoryModel->topics()
            ->published()
            ->withCount(['questions' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('stage_number')
            ->get();

        $materials = StudyMaterial::query()
            ->published()
            ->where('category_id', $categoryModel->id)
            ->with('topic')
            ->latest('id')
            ->limit(6)
            ->get();

        $resources = LibraryResource::query()
            ->published()
            ->where('category_slug', $categoryModel->slug)
            ->latest('id')
            ->limit(6)
            ->get();

        $faqs = Faq::query()
            ->where('page_key', $categoryModel->slug)
            ->orderBy('sort_order')
            ->get();

        $otherCategories = Category::query()
            ->whereKeyNot($categoryModel->id)
            ->orderBy('sort_order')
            ->get();

        $canonicalRoute = match ($categoryModel->slug) {
            'twk' => route('category.twk'),
            'tiu' => route('category.tiu'),
            'tkp' => route('category.tkp'),
            'skb' => route('category.skb'),
            default => route('category.show', $categoryModel),
        };

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => $categoryModel->short_name . ' CPNS', 'name' => $categoryModel->short_name . ' CPNS', 'url' => $canonicalRoute],
        ];

        $schemas = array_values(array_filter([
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->quiz(
                'Latihan Soal ' . $categoryModel->name . ' (' . $categoryModel->short_name . ') CPNS',
                $categoryModel->seo_description,
                $canonicalRoute,
                $categoryModel->name,
                (int) $categoryModel->questions_count
            ),
            $this->seoSchema->faqPage($faqs),
        ]));

        return view('pages.category', array_merge(
            $this->seoMeta(
                $categoryModel->seo_title,
                $categoryModel->seo_description,
                $canonicalRoute
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'category' => $categoryModel,
                'topics' => $topics,
                'materials' => $materials,
                'resources' => $resources,
                'faqs' => $faqs,
                'otherCategories' => $otherCategories,
                'completedTopicStars' => $this->completedTopicStars($request),
            ]
        ));
    }
}

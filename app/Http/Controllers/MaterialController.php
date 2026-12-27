<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\StudyMaterial;
use App\Services\SeoSchemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function __construct(
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount(['studyMaterials' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')
            ->get();

        $activeCategory = $request->query('kategori');
        if (! is_string($activeCategory) || ! $categories->contains('slug', $activeCategory)) {
            $activeCategory = null;
        }

        $search = trim((string) $request->query('q', ''));
        if (mb_strlen($search) > 100) {
            $search = mb_substr($search, 0, 100);
        }

        $materials = StudyMaterial::query()
            ->published()
            ->with(['category', 'topic'])
            ->when($activeCategory !== null, function ($query) use ($activeCategory): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', '%' . $search . '%')
                        ->orWhere('excerpt', 'like', '%' . $search . '%');
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Materi & Rangkuman CPNS', 'name' => 'Materi & Rangkuman CPNS', 'url' => route('materials.index')],
        ];

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->learningResource(
                'Rangkuman Materi & Cheat Sheet CPNS GoCPNS',
                'Kumpulan ringkasan materi, rumus cepat, dan trik menjawab soal TWK, TIU, TKP, dan SKB CPNS.',
                route('materials.index'),
                'Study Guide'
            ),
        ];

        return view('pages.materials-index', array_merge(
            $this->seoMeta(
                'Rangkuman Materi & Cheat Sheet CPNS TWK TIU TKP SKB | GoCPNS',
                'Pelajari rangkuman materi CPNS terkurasi, rumus cepat TIU, poin penting TWK dan TKP, serta panduan SKB siap baca untuk persiapan seleksi ASN.',
                route('materials.index')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'categories' => $categories,
                'activeCategory' => $activeCategory,
                'search' => $search,
                'materials' => $materials,
            ]
        ));
    }

    public function show(Category $category, StudyMaterial $material): View
    {
        abort_unless($material->is_published && (int) $material->category_id === (int) $category->id, 404);

        $material->load(['category', 'topic']);

        $relatedMaterials = StudyMaterial::query()
            ->published()
            ->where('category_id', $category->id)
            ->whereKeyNot($material->id)
            ->with('category')
            ->limit(4)
            ->get();

        $categoryUrl = match ($category->slug) {
            'twk' => route('category.twk'),
            'tiu' => route('category.tiu'),
            'tkp' => route('category.tkp'),
            'skb' => route('category.skb'),
            default => route('category.show', $category),
        };

        $canonical = route('materials.show', [$category, $material]);

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Materi', 'name' => 'Materi', 'url' => route('materials.index')],
            ['label' => $category->short_name, 'name' => $category->short_name, 'url' => $categoryUrl],
            ['label' => $material->title, 'name' => $material->title, 'url' => $canonical],
        ];

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->article($material, $canonical),
        ];

        return view('pages.material-show', array_merge(
            $this->seoMeta(
                $material->seo_title,
                $material->seo_description,
                $canonical,
                'article'
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'category' => $category,
                'material' => $material,
                'relatedMaterials' => $relatedMaterials,
            ]
        ));
    }
}

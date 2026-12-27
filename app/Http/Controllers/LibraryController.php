<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\LibraryResource;
use App\Services\LibraryFileService;
use App\Services\SeoSchemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LibraryController extends Controller
{
    /** @var array<string, string> */
    public const CATEGORY_LABELS = [
        'twk' => 'TWK',
        'tiu' => 'TIU',
        'tkp' => 'TKP',
        'skb' => 'SKB',
        'tryout' => 'Tryout SKD',
        'formasi_2026' => 'Formasi & CPNS 2026',
        'regulasi' => 'Regulasi & UU',
        'psikotes' => 'Psikotes & TPA',
    ];

    /** @var array<string, string> */
    public const FORMAT_LABELS = [
        'pdf' => 'PDF',
        'video' => 'Video',
        'document' => 'Dokumen',
        'slide' => 'Slide',
        'image' => 'Gambar',
        'spreadsheet' => 'Spreadsheet',
        'archive' => 'Arsip ZIP/RAR',
    ];

    public function __construct(
        private readonly LibraryFileService $fileService,
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        if (mb_strlen($search) > 120) {
            $search = mb_substr($search, 0, 120);
        }

        $activeCategory = $request->query('kategori');
        if (! is_string($activeCategory) || ! array_key_exists($activeCategory, self::CATEGORY_LABELS)) {
            $activeCategory = null;
        }

        $activeFormat = $request->query('format');
        if (! is_string($activeFormat) || ! array_key_exists($activeFormat, self::FORMAT_LABELS)) {
            $activeFormat = null;
        }

        $allowedPerPage = [24, 48, 96];
        $perPage = (int) $request->query('per_page', 24);
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 24;
        }

        $resources = LibraryResource::query()
            ->published()
            ->when($activeCategory !== null, fn ($q) => $q->where('category_slug', $activeCategory))
            ->when($activeFormat !== null, fn ($q) => $q->where('format_type', $activeFormat))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', '%' . $search . '%')
                        ->orWhere('original_filename', 'like', '%' . $search . '%')
                        ->orWhere('text_excerpt', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('title')
            ->paginate($perPage)
            ->withQueryString();

        $categoryCounts = LibraryResource::query()
            ->published()
            ->selectRaw('category_slug, COUNT(*) as total')
            ->groupBy('category_slug')
            ->pluck('total', 'category_slug')
            ->map(fn ($v) => (int) $v)
            ->all();

        $formatCounts = LibraryResource::query()
            ->published()
            ->selectRaw('format_type, COUNT(*) as total')
            ->groupBy('format_type')
            ->pluck('total', 'format_type')
            ->map(fn ($v) => (int) $v)
            ->all();

        $totalResources = array_sum($categoryCounts);

        $faqs = Faq::query()
            ->where('page_key', 'library')
            ->orderBy('sort_order')
            ->get();

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Perpustakaan Arsip CPNS', 'name' => 'Perpustakaan Arsip CPNS', 'url' => route('library.index')],
        ];

        $schemas = array_values(array_filter([
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->learningResource(
                'Perpustakaan Arsip Belajar CPNS GoCPNS',
                'Koleksi arsip PDF modul, video pembahasan, slide, dan soal latihan CPNS TWK, TIU, TKP, dan SKB yang dapat dicari dan dibaca langsung.',
                route('library.index'),
                'Digital Library'
            ),
            $this->seoSchema->faqPage($faqs),
        ]));

        return view('pages.library-index', array_merge(
            $this->seoMeta(
                'Perpustakaan Arsip CPNS: PDF Modul, Video & Bank Soal | GoCPNS',
                'Jelajahi ribuan arsip PDF, video pembelajaran, slide, dan modul SKD/SKB CPNS terindeks lengkap dengan pencarian cepat dan pembaca langsung.',
                route('library.index')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'resources' => $resources,
                'search' => $search,
                'activeCategory' => $activeCategory,
                'activeFormat' => $activeFormat,
                'perPage' => $perPage,
                'categoryLabels' => self::CATEGORY_LABELS,
                'formatLabels' => self::FORMAT_LABELS,
                'categoryCounts' => $categoryCounts,
                'formatCounts' => $formatCounts,
                'totalResources' => $totalResources,
                'faqs' => $faqs,
            ]
        ));
    }

    public function show(LibraryResource $resource): View
    {
        abort_unless($resource->is_published, 404);

        $relatedResources = LibraryResource::query()
            ->published()
            ->where('category_slug', $resource->category_slug)
            ->whereKeyNot($resource->id)
            ->orderBy('title')
            ->limit(6)
            ->get();

        $canonical = route('library.show', $resource);
        $categoryLabel = self::CATEGORY_LABELS[$resource->category_slug] ?? strtoupper($resource->category_slug);
        $formatLabel = self::FORMAT_LABELS[$resource->format_type] ?? strtoupper($resource->format_type);

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Arsip CPNS', 'name' => 'Arsip CPNS', 'url' => route('library.index')],
            ['label' => $categoryLabel, 'name' => $categoryLabel, 'url' => route('library.index', ['kategori' => $resource->category_slug])],
            ['label' => $resource->title, 'name' => $resource->title, 'url' => $canonical],
        ];

        $description = $resource->text_excerpt
            ? mb_substr(preg_replace('/\s+/', ' ', trim($resource->text_excerpt)) ?? '', 0, 155)
            : 'Baca dan unduh arsip belajar CPNS ' . $resource->title . ' (' . $formatLabel . ', kategori ' . $categoryLabel . ') di GoCPNS.';

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
            $this->seoSchema->learningResource(
                $resource->title,
                $description,
                $canonical,
                $formatLabel,
                $resource->mime_type
            ),
        ];

        return view('pages.library-show', array_merge(
            $this->seoMeta(
                mb_substr($resource->title, 0, 52) . ' | Arsip GoCPNS',
                $description,
                $canonical
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'resource' => $resource,
                'categoryLabel' => $categoryLabel,
                'formatLabel' => $formatLabel,
                'fileAvailable' => $this->fileService->isAvailable($resource),
                'streamUrl' => route('library.stream', $resource),
                'downloadUrl' => route('library.stream', ['resource' => $resource, 'download' => 1]),
                'relatedResources' => $relatedResources,
            ]
        ));
    }

    public function stream(Request $request, LibraryResource $resource): StreamedResponse
    {
        $forceDownload = (bool) $request->boolean('download', false);

        return $this->fileService->streamResource($resource, $request, $forceDownload);
    }
}

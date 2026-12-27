<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Faq;
use App\Models\LibraryResource;
use App\Models\StudyMaterial;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndLibraryTest extends TestCase
{
    use RefreshDatabase;

    private Category $twk;
    private Topic $topic;
    private StudyMaterial $material;
    private LibraryResource $resource;

    protected function setUp(): void
    {
        parent::setUp();

        $categories = [
            ['slug' => 'twk', 'name' => 'Tes Wawasan Kebangsaan', 'short_name' => 'TWK', 'passing_grade' => 65, 'question_count_tryout' => 30, 'sort_order' => 1],
            ['slug' => 'tiu', 'name' => 'Tes Intelegensia Umum', 'short_name' => 'TIU', 'passing_grade' => 80, 'question_count_tryout' => 35, 'sort_order' => 2],
            ['slug' => 'tkp', 'name' => 'Tes Karakteristik Pribadi', 'short_name' => 'TKP', 'passing_grade' => 166, 'question_count_tryout' => 45, 'sort_order' => 3],
            ['slug' => 'skb', 'name' => 'Seleksi Kompetensi Bidang', 'short_name' => 'SKB', 'passing_grade' => null, 'question_count_tryout' => 0, 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            $created = Category::create(array_merge($cat, [
                'description' => "Panduan lengkap dan latihan {$cat['short_name']} CPNS.",
                'accent_hex' => '#1E3A5F',
                'seo_title' => "Latihan Soal {$cat['short_name']} CPNS & Pembahasan - GoCPNS",
                'seo_description' => "Bank soal {$cat['short_name']} CPNS terkurasi lengkap pembahasan.",
            ]));

            if ($cat['slug'] === 'twk') {
                $this->twk = $created;
            }
        }

        $this->topic = Topic::create([
            'category_id' => $this->twk->id,
            'slug' => 'pancasila',
            'name' => 'Pancasila & Pengamalan',
            'stage_number' => 1,
            'summary' => 'Ringkasan nilai dasar dan implementasi Pancasila.',
            'seo_title' => 'Latihan TWK Pancasila CPNS - GoCPNS',
            'seo_description' => 'Latihan soal TWK Pancasila lengkap pembahasan resmi.',
            'estimated_minutes' => 10,
            'is_published' => true,
        ]);

        $this->material = StudyMaterial::create([
            'category_id' => $this->twk->id,
            'topic_id' => $this->topic->id,
            'slug' => 'rangkuman-pancasila-cpns',
            'title' => 'Rangkuman Pancasila dan Butir Pengamalan untuk TWK CPNS',
            'excerpt' => 'Ringkasan padat nilai instrumental dan praksis Pancasila.',
            'content_sections' => [
                [
                    'heading' => 'Kedudukan Pancasila',
                    'body' => 'Pancasila adalah dasar negara dan pandangan hidup bangsa Indonesia.',
                    'bullets' => ['Sumber dari segala sumber hukum', 'Ideologi terbuka'],
                ],
            ],
            'reading_minutes' => 5,
            'source_reference' => 'Modul TWK CPNS',
            'seo_title' => 'Rangkuman Pancasila TWK CPNS - GoCPNS',
            'seo_description' => 'Ringkasan materi Pancasila dan trik cepat menjawab TWK CPNS.',
            'is_published' => true,
        ]);

        $this->resource = LibraryResource::create([
            'slug' => 'modul-twk-pancasila-pdf',
            'title' => 'Modul Lengkap TWK Pancasila CPNS',
            'original_filename' => 'Modul_TWK_Pancasila.pdf',
            'relative_path' => 'Modul_TWK_Pancasila.pdf',
            'category_slug' => 'twk',
            'format_type' => 'pdf',
            'mime_type' => 'application/pdf',
            'file_size_bytes' => 204800,
            'sha256_hash' => hash('sha256', 'modul-twk-pancasila'),
            'text_excerpt' => 'Ringkasan isi modul TWK Pancasila untuk persiapan SKD CPNS.',
            'page_count' => 12,
            'is_published' => true,
        ]);

        Faq::create([
            'page_key' => 'home',
            'question' => 'Berapa nilai ambang batas SKD CPNS jalur umum?',
            'answer' => 'Nilai ambang batas jalur umum adalah TWK 65, TIU 80, dan TKP 166.',
            'sort_order' => 1,
        ]);
    }

    public function test_all_pillar_and_cluster_urls_return_200_with_unique_titles_canonicals_and_valid_jsonld(): void
    {
        $pillarUrls = [
            '/',
            '/peta-misi',
            '/twk',
            '/tiu',
            '/tkp',
            '/skb',
            '/tryout-cat-cpns',
            '/passing-grade-cpns',
            '/materi',
            '/arsip',
            '/leaderboard',
        ];

        $clusterUrls = [
            "/latihan/twk/{$this->topic->slug}",
            "/materi/twk/{$this->material->slug}",
            "/arsip/{$this->resource->slug}",
        ];

        $seenTitles = [];

        foreach (array_merge($pillarUrls, $clusterUrls) as $url) {
            $resp = $this->get($url);
            $resp->assertStatus(200, "URL {$url} failed to return HTTP 200");

            $html = $resp->getContent();

            $title = $this->extractTitle($html);
            $this->assertNotEmpty($title, "Missing <title> on {$url}");
            $this->assertNotContains($title, $seenTitles, "Duplicate <title> '{$title}' detected on {$url}");
            $seenTitles[] = $title;

            $canonical = $this->extractCanonical($html);
            $this->assertNotEmpty($canonical, "Missing canonical link on {$url}");

            $schemas = $this->extractJsonLd($html);
            $this->assertNotEmpty($schemas, "Missing JSON-LD schema on {$url}");
            foreach ($schemas as $schema) {
                $this->assertArrayHasKey('@context', $schema, "JSON-LD missing @context on {$url}");
                $this->assertArrayHasKey('@type', $schema, "JSON-LD missing @type on {$url}");
            }
        }
    }

    public function test_dynamic_sitemap_xml_is_valid_and_contains_db_slugs(): void
    {
        $resp = $this->get('/sitemap.xml');
        $resp->assertOk();
        $this->assertStringContainsString('xml', strtolower((string) $resp->headers->get('Content-Type')));

        $xmlContent = $resp->getContent();
        $xml = simplexml_load_string($xmlContent);
        $this->assertNotFalse($xml, 'sitemap.xml must be well-formed XML');

        $this->assertStringContainsString('/twk', $xmlContent);
        $this->assertStringContainsString('/tryout-cat-cpns', $xmlContent);
        $this->assertStringContainsString($this->topic->slug, $xmlContent);
        $this->assertStringContainsString($this->material->slug, $xmlContent);
    }

    public function test_robots_txt_contains_disallow_rules_and_sitemap(): void
    {
        $resp = $this->get('/robots.txt');
        $resp->assertOk();

        $body = $resp->getContent();
        $this->assertStringContainsString('User-agent: *', $body);
        $this->assertStringContainsString('Disallow: /api/', $body);
        $this->assertStringContainsString('Disallow: /sesi/', $body);
        $this->assertStringContainsString('Disallow: /profil', $body);
        $this->assertStringContainsString('Disallow: /masuk', $body);
        $this->assertStringContainsString('Disallow: /daftar', $body);
        $this->assertStringContainsString('Sitemap:', $body);
    }

    public function test_library_archive_supports_search_and_category_filter(): void
    {
        $resp = $this->get('/arsip?q=Pancasila&kategori=twk&format=pdf');
        $resp->assertOk();
        $resp->assertSee('Modul Lengkap TWK Pancasila CPNS');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LibraryResource;
use App\Models\StudyMaterial;
use App\Models\Topic;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('quest-map'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tryout.lobby'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.95'],
            ['loc' => route('passing-grade'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('materials.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => route('library.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => route('leaderboard'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.7'],
        ];

        $categories = Category::query()->orderBy('sort_order')->get();
        foreach ($categories as $category) {
            $loc = match ($category->slug) {
                'twk' => route('category.twk'),
                'tiu' => route('category.tiu'),
                'tkp' => route('category.tkp'),
                'skb' => route('category.skb'),
                default => route('category.show', $category),
            };
            $urls[] = [
                'loc' => $loc,
                'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        $topics = Topic::query()->published()->with('category')->orderBy('id')->get();
        foreach ($topics as $topic) {
            if ($topic->category === null) {
                continue;
            }
            $urls[] = [
                'loc' => route('quiz.topic', [$topic->category, $topic]),
                'lastmod' => ($topic->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $materials = StudyMaterial::query()->published()->with('category')->orderBy('id')->get();
        foreach ($materials as $material) {
            if ($material->category === null) {
                continue;
            }
            $urls[] = [
                'loc' => route('materials.show', [$material->category, $material]),
                'lastmod' => ($material->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $resources = LibraryResource::query()->published()->orderBy('id')->limit(500)->get(['slug', 'updated_at']);
        foreach ($resources as $resource) {
            $urls[] = [
                'loc' => route('library.show', $resource),
                'lastmod' => ($resource->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>' . e($item['loc']) . '</loc>';
            $lines[] = '    <lastmod>' . e($item['lastmod']) . '</lastmod>';
            $lines[] = '    <changefreq>' . e($item['changefreq']) . '</changefreq>';
            $lines[] = '    <priority>' . e($item['priority']) . '</priority>';
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('seo.sitemap');

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /api/',
            'Disallow: /sesi/',
            'Disallow: /tryout-cat-cpns/arena/',
            'Disallow: /tryout-cat-cpns/hasil/',
            'Disallow: /profil',
            'Disallow: /masuk',
            'Disallow: /daftar',
            '',
            'Sitemap: ' . $sitemapUrl,
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

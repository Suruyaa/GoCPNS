<?php

namespace App\Services;

use App\Models\StudyMaterial;

class SeoSchemaService
{
    /**
     * @return array<string, mixed>
     */
    public function webSite(): array
    {
        $baseUrl = rtrim((string) config('app.url', url('/')), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'GoCPNS',
            'alternateName' => 'GoCPNS Latihan CAT dan Perpustakaan CPNS',
            'url' => $baseUrl . '/',
            'inLanguage' => 'id-ID',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $baseUrl . '/arsip?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function organization(): array
    {
        $baseUrl = rtrim((string) config('app.url', url('/')), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'GoCPNS',
            'url' => $baseUrl . '/',
            'logo' => $baseUrl . '/favicon.svg',
            'description' => 'Platform kuis bergaya game, simulasi Tryout CAT BKN 110 soal, dan perpustakaan arsip belajar CPNS.',
        ];
    }

    /**
     * @param  array<int, array{name:string,url:string}>  $items
     * @return array<string, mixed>
     */
    public function breadcrumb(array $items): array
    {
        $listElements = [];
        foreach (array_values($items) as $index => $item) {
            $listElements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listElements,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function quiz(string $name, string $description, string $url, string $about, ?int $questionCount = null): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Quiz',
            'name' => $name,
            'description' => $description,
            'url' => $url,
            'inLanguage' => 'id-ID',
            'educationalLevel' => 'Seleksi CPNS ASN',
            'about' => [
                '@type' => 'Thing',
                'name' => $about,
            ],
            'provider' => [
                '@type' => 'Organization',
                'name' => 'GoCPNS',
            ],
        ];

        if ($questionCount !== null && $questionCount > 0) {
            $schema['numberOfQuestions'] = $questionCount;
        }

        return $schema;
    }

    /**
     * @return array<string, mixed>
     */
    public function learningResource(
        string $name,
        string $description,
        string $url,
        string $learningResourceType = 'Study Guide',
        ?string $encodingFormat = null
    ): array {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LearningResource',
            'name' => $name,
            'description' => $description,
            'url' => $url,
            'inLanguage' => 'id-ID',
            'learningResourceType' => $learningResourceType,
            'educationalLevel' => 'Seleksi CPNS ASN',
            'provider' => [
                '@type' => 'Organization',
                'name' => 'GoCPNS',
            ],
        ];

        if ($encodingFormat !== null && $encodingFormat !== '') {
            $schema['encodingFormat'] = $encodingFormat;
        }

        return $schema;
    }

    /**
     * @return array<string, mixed>
     */
    public function article(StudyMaterial $material, string $url): array
    {
        $baseUrl = rtrim((string) config('app.url', url('/')), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $material->title,
            'description' => $material->seo_description ?: $material->excerpt,
            'inLanguage' => 'id-ID',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'author' => [
                '@type' => 'Organization',
                'name' => 'Tim Kurasi GoCPNS',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'GoCPNS',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $baseUrl . '/favicon.svg',
                ],
            ],
            'datePublished' => ($material->created_at ?? now())->toAtomString(),
            'dateModified' => ($material->updated_at ?? now())->toAtomString(),
        ];
    }

    /**
     * @param  iterable<int, mixed>  $faqs
     * @return array<string, mixed>|null
     */
    public function faqPage(iterable $faqs): ?array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $question = is_array($faq) ? ($faq['question'] ?? '') : ($faq->question ?? '');
            $answer = is_array($faq) ? ($faq['answer'] ?? '') : ($faq->answer ?? '');

            if ($question === '' || $answer === '') {
                continue;
            }

            $entities[] = [
                '@type' => 'Question',
                'name' => (string) $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => (string) $answer,
                ],
            ];
        }

        if (count($entities) === 0) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }
}

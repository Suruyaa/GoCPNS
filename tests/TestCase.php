<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Extract all JSON-LD blocks from an HTML response string.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function extractJsonLd(string $html): array
    {
        preg_match_all(
            '/<script[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is',
            $html,
            $matches
        );

        $schemas = [];
        foreach ($matches[1] ?? [] as $rawJson) {
            $decoded = json_decode(trim($rawJson), true, 512, JSON_THROW_ON_ERROR);
            if (is_array($decoded)) {
                $schemas[] = $decoded;
            }
        }

        return $schemas;
    }

    /**
     * Extract the first matching HTML tag inner text using regex.
     */
    protected function extractTitle(string $html): ?string
    {
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            return trim(html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return null;
    }

    /**
     * Extract canonical href from HTML head.
     */
    protected function extractCanonical(string $html): ?string
    {
        if (preg_match('/<link[^>]+rel=["\']canonical["\'][^>]+href=["\']([^"\']+)["\']/i', $html, $matches)) {
            return trim($matches[1]);
        }
        if (preg_match('/<link[^>]+href=["\']([^"\']+)["\'][^>]+rel=["\']canonical["\']/i', $html, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve best earned stars per topic for the current authenticated user or guest token.
     *
     * @return array<int, int>
     */
    protected function completedTopicStars(Request $request): array
    {
        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');

        $query = QuizAttempt::query()
            ->where('mode', QuizAttempt::MODE_STAGE)
            ->whereNotNull('topic_id')
            ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED]);

        if ($user !== null) {
            $query->where('user_id', $user->id);
        } elseif (is_string($guestTokenHash) && $guestTokenHash !== '') {
            $query->whereNull('user_id')->where('guest_token_hash', $guestTokenHash);
        } else {
            return [];
        }

        return $query
            ->selectRaw('topic_id, MAX(stars) as max_stars')
            ->groupBy('topic_id')
            ->pluck('max_stars', 'topic_id')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    /**
     * Build standard SEO metadata array expected by partials/seo-head.blade.php.
     *
     * @return array{seoTitle:string,seoDescription:string,seoCanonical:string,seoType:string,seoRobots:string}
     */
    protected function seoMeta(
        string $title,
        string $description,
        ?string $canonical = null,
        string $type = 'website',
        string $robots = 'index, follow'
    ): array {
        return [
            'seoTitle' => $title,
            'seoDescription' => $description,
            'seoCanonical' => $canonical ?? url()->current(),
            'seoType' => $type,
            'seoRobots' => $robots,
        ];
    }
}

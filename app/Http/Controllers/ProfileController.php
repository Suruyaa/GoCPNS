<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');

        $allBadges = Badge::query()->orderBy('id')->get();
        $unlockedBadgeIds = [];

        if ($user !== null) {
            $user->load('badges');
            $unlockedBadgeIds = $user->badges->pluck('id')->map(fn ($id) => (int) $id)->all();

            $attempts = QuizAttempt::query()
                ->with(['topic.category'])
                ->where('user_id', $user->id)
                ->latest('started_at')
                ->limit(25)
                ->get();

            $xpProgress = $user->xpProgress();
            $stats = [
                'total_attempts' => QuizAttempt::query()
                    ->where('user_id', $user->id)
                    ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])
                    ->count(),
                'tryout_passed' => QuizAttempt::query()
                    ->where('user_id', $user->id)
                    ->where('mode', QuizAttempt::MODE_TRYOUT)
                    ->where('passed_passing_grade', true)
                    ->count(),
                'best_tryout_score' => (int) (QuizAttempt::query()
                    ->where('user_id', $user->id)
                    ->where('mode', QuizAttempt::MODE_TRYOUT)
                    ->max('score_total') ?? 0),
                'current_streak' => (int) $user->current_streak,
                'longest_streak' => (int) $user->longest_streak,
                'badges_unlocked' => count($unlockedBadgeIds),
            ];
        } else {
            $attempts = (is_string($guestTokenHash) && $guestTokenHash !== '')
                ? QuizAttempt::query()
                    ->with(['topic.category'])
                    ->whereNull('user_id')
                    ->where('guest_token_hash', $guestTokenHash)
                    ->latest('started_at')
                    ->limit(25)
                    ->get()
                : collect();

            $guestXp = (int) $attempts->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])->sum('xp_earned');
            $xpProgress = [
                'level' => 1,
                'rank_title' => 'Calon Pejuang (Tamu)',
                'current_xp' => $guestXp,
                'level_floor_xp' => 0,
                'next_level_xp' => 250,
                'xp_in_level' => min(250, $guestXp),
                'xp_needed' => max(0, 250 - $guestXp),
                'progress_percent' => min(100, (int) round(($guestXp / 250) * 100)),
            ];

            $stats = [
                'total_attempts' => $attempts->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])->count(),
                'tryout_passed' => $attempts->where('mode', QuizAttempt::MODE_TRYOUT)->where('passed_passing_grade', true)->count(),
                'best_tryout_score' => (int) ($attempts->where('mode', QuizAttempt::MODE_TRYOUT)->max('score_total') ?? 0),
                'current_streak' => 0,
                'longest_streak' => 0,
                'badges_unlocked' => 0,
            ];
        }

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil Pejuang', 'name' => 'Profil Pejuang', 'url' => route('profile')],
        ];

        return view('pages.profile', array_merge(
            $this->seoMeta(
                'Profil Pejuang CPNS: Pangkat ASN, XP & Riwayat Latihan | GoCPNS',
                'Lihat pangkat ASN, progres XP, streak harian, koleksi lencana pencapaian, dan riwayat Tryout CAT Anda di GoCPNS.',
                route('profile'),
                'website',
                'noindex, nofollow'
            ),
            [
                'breadcrumbs' => $breadcrumbs,
                'user' => $user,
                'isGuest' => $user === null,
                'xpProgress' => $xpProgress,
                'stats' => $stats,
                'allBadges' => $allBadges,
                'unlockedBadgeIds' => $unlockedBadgeIds,
                'attempts' => $attempts,
            ]
        ));
    }
}

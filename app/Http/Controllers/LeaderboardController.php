<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\SeoSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __construct(
        private readonly SeoSchemaService $seoSchema
    ) {}

    public function index(Request $request): View
    {
        $period = $request->query('periode', 'all');
        if (! in_array($period, ['all', 'weekly'], true)) {
            $period = 'all';
        }

        if ($period === 'weekly') {
            $since = now('Asia/Jakarta')->subDays(7)->utc();

            $weeklyTotals = QuizAttempt::query()
                ->select([
                    'user_id',
                    DB::raw('SUM(xp_earned) as period_xp'),
                    DB::raw('COUNT(*) as period_attempts'),
                    DB::raw('MAX(score_total) as best_score'),
                ])
                ->whereNotNull('user_id')
                ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])
                ->where('completed_at', '>=', $since)
                ->groupBy('user_id')
                ->orderByDesc('period_xp')
                ->limit(50)
                ->get();

            $usersById = User::query()
                ->whereIn('id', $weeklyTotals->pluck('user_id'))
                ->get(['id', 'name', 'username', 'xp', 'level', 'rank_title', 'current_streak'])
                ->keyBy('id');

            $entries = $weeklyTotals->values()->map(function ($row, int $idx) use ($usersById): ?array {
                $user = $usersById->get($row->user_id);
                if ($user === null) {
                    return null;
                }

                return [
                    'rank' => $idx + 1,
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'xp' => (int) $row->period_xp,
                    'total_xp' => (int) $user->xp,
                    'level' => (int) $user->level,
                    'rank_title' => $user->rank_title,
                    'current_streak' => (int) $user->current_streak,
                    'attempts_count' => (int) $row->period_attempts,
                    'best_score' => (int) $row->best_score,
                ];
            })->filter()->values();
        } else {
            $users = User::query()
                ->withCount([
                    'attempts as completed_attempts_count' => fn ($q) => $q->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED]),
                ])
                ->orderByDesc('xp')
                ->orderByDesc('current_streak')
                ->orderBy('id')
                ->limit(50)
                ->get(['id', 'name', 'username', 'xp', 'level', 'rank_title', 'current_streak']);

            $entries = $users->values()->map(fn (User $user, int $idx): array => [
                'rank' => $idx + 1,
                'user_id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'xp' => (int) $user->xp,
                'total_xp' => (int) $user->xp,
                'level' => (int) $user->level,
                'rank_title' => $user->rank_title,
                'current_streak' => (int) $user->current_streak,
                'attempts_count' => (int) $user->completed_attempts_count,
                'best_score' => null,
            ]);
        }

        $podium = $entries->take(3)->values();
        $currentUserEntry = null;
        if ($request->user() !== null) {
            $currentUserEntry = $entries->firstWhere('user_id', $request->user()->id);
        }

        $breadcrumbs = [
            ['label' => 'Beranda', 'name' => 'Beranda', 'url' => route('home')],
            ['label' => 'Peringkat Pejuang CPNS', 'name' => 'Peringkat Pejuang CPNS', 'url' => route('leaderboard')],
        ];

        $schemas = [
            $this->seoSchema->breadcrumb($breadcrumbs),
        ];

        return view('pages.leaderboard', array_merge(
            $this->seoMeta(
                'Leaderboard Pejuang CPNS: Peringkat XP & Pangkat ASN | GoCPNS',
                'Pantau peringkat mingguan dan global pejuang CPNS berdasarkan XP latihan, Tryout CAT BKN, streak harian, dan pangkat ASN di GoCPNS.',
                route('leaderboard')
            ),
            [
                'schemas' => $schemas,
                'breadcrumbs' => $breadcrumbs,
                'period' => $period,
                'podium' => $podium,
                'entries' => $entries,
                'currentUserEntry' => $currentUserEntry,
            ]
        ));
    }
}

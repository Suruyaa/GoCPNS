<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Opt-in local demo leaderboard profiles only.
 * NOT invoked by DatabaseSeeder; run explicitly with:
 * php artisan db:seed --class=DemoLeaderboardSeeder
 */
class DemoLeaderboardSeeder extends Seeder
{
    public function run(): void
    {
        $demoPlayers = [
            [
                'name' => 'Raka Pratama',
                'username' => 'raka_asn',
                'email' => 'raka.demo@gocpns.id',
                'xp' => 2850,
                'level' => 12,
                'rank_title' => 'Kepala Bidang',
                'current_streak' => 14,
                'longest_streak' => 21,
            ],
            [
                'name' => 'Nadia Kusuma',
                'username' => 'nadia_skd',
                'email' => 'nadia.demo@gocpns.id',
                'xp' => 2240,
                'level' => 9,
                'rank_title' => 'Pranata Ahli',
                'current_streak' => 9,
                'longest_streak' => 15,
            ],
            [
                'name' => 'Bagas Wijaya',
                'username' => 'bagas_cat',
                'email' => 'bagas.demo@gocpns.id',
                'xp' => 1680,
                'level' => 7,
                'rank_title' => 'Analis Muda',
                'current_streak' => 6,
                'longest_streak' => 11,
            ],
            [
                'name' => 'Siti Rahmawati',
                'username' => 'siti_pejuang',
                'email' => 'siti.demo@gocpns.id',
                'xp' => 1120,
                'level' => 5,
                'rank_title' => 'Analis Muda',
                'current_streak' => 4,
                'longest_streak' => 7,
            ],
            [
                'name' => 'Dimas Saputra',
                'username' => 'dimas_twk',
                'email' => 'dimas.demo@gocpns.id',
                'xp' => 640,
                'level' => 3,
                'rank_title' => 'Pelamar Siaga',
                'current_streak' => 3,
                'longest_streak' => 5,
            ],
        ];

        foreach ($demoPlayers as $player) {
            User::firstOrCreate(
                ['email' => $player['email']],
                array_merge($player, [
                    'password' => Hash::make('PejuangCPNS2026!'),
                    'last_played_date' => now('Asia/Jakarta')->toDateString(),
                ])
            );
        }
    }
}

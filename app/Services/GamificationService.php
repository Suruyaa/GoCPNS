<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\QuizAttempt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public const BASE_QUESTION_XP = 15;
    public const TRYOUT_COMPLETION_XP = 150;
    public const TRYOUT_PASS_BONUS_XP = 200;
    public const XP_PER_LEVEL = 250;
    public const TIMEZONE = 'Asia/Jakarta';

    /** @var array<int, int> */
    public const STAGE_STAR_BONUSES = [
        0 => 0,
        1 => 30,
        2 => 60,
        3 => 100,
    ];

    public function comboMultiplier(int $combo): float
    {
        if ($combo >= 5) {
            return 2.0;
        }
        if ($combo >= 3) {
            return 1.5;
        }

        return 1.0;
    }

    public function calculateQuestionXp(bool $isCorrect, int $currentCombo): int
    {
        if (! $isCorrect) {
            return 0;
        }

        return (int) round(self::BASE_QUESTION_XP * $this->comboMultiplier($currentCombo));
    }

    public function calculateStageAttemptXp(QuizAttempt $attempt, int $stars): int
    {
        $answers = $attempt->answers()
            ->whereNotNull('selected_option')
            ->orderBy('answered_at')
            ->orderBy('id')
            ->get();

        $combo = 0;
        $xp = 0;

        foreach ($answers as $answer) {
            if ($answer->is_correct) {
                $combo++;
                $xp += $this->calculateQuestionXp(true, $combo);
            } else {
                $combo = 0;
            }
        }

        $starBonus = self::STAGE_STAR_BONUSES[$stars] ?? 0;

        return $xp + $starBonus;
    }

    public function calculateTryoutAttemptXp(bool $passedPassingGrade): int
    {
        return self::TRYOUT_COMPLETION_XP + ($passedPassingGrade ? self::TRYOUT_PASS_BONUS_XP : 0);
    }

    public function levelFromXp(int $xp): int
    {
        return max(1, (int) floor(max(0, $xp) / self::XP_PER_LEVEL) + 1);
    }

    public function rankTitleForLevel(int $level): string
    {
        return match (true) {
            $level >= 15 => 'Pejabat Utama Nusantara',
            $level >= 11 => 'Kepala Bidang',
            $level >= 8 => 'Pranata Ahli',
            $level >= 5 => 'Analis Muda',
            $level >= 3 => 'Pelamar Siaga',
            default => 'Calon Pejuang',
        };
    }

    /**
     * Credit XP, update Asia/Jakarta daily streak, unlock badges, and recompute ASN rank.
     *
     * @return array{unlocked_badges:array<int,array{slug:string,name:string,xp_bonus:int}>,level_up:bool,new_level:int,rank_title:string}
     */
    public function applyAttemptRewards(User $user, QuizAttempt $attempt): array
    {
        $oldLevel = max(1, (int) $user->level);

        $user->xp = max(0, (int) $user->xp) + max(0, (int) $attempt->xp_earned);
        $this->updateDailyStreak($user);

        $user->level = $this->levelFromXp((int) $user->xp);
        $user->rank_title = $this->rankTitleForLevel((int) $user->level);
        $user->save();

        $unlockedBadges = $this->evaluateAndUnlockBadges($user, $attempt);

        if (count($unlockedBadges) > 0) {
            $bonusXp = array_sum(array_column($unlockedBadges, 'xp_bonus'));
            if ($bonusXp > 0) {
                $user->xp = (int) $user->xp + $bonusXp;
                $user->level = $this->levelFromXp((int) $user->xp);
                $user->rank_title = $this->rankTitleForLevel((int) $user->level);
                $user->save();
            }
        }

        return [
            'unlocked_badges' => $unlockedBadges,
            'level_up' => (int) $user->level > $oldLevel,
            'new_level' => (int) $user->level,
            'rank_title' => (string) $user->rank_title,
        ];
    }

    public function updateDailyStreak(User $user, ?Carbon $now = null): void
    {
        $jakartaNow = ($now ? $now->copy() : now())->timezone(self::TIMEZONE);
        $today = $jakartaNow->toDateString();
        $yesterday = $jakartaNow->copy()->subDay()->toDateString();
        $lastPlayed = $user->last_played_date?->toDateString();

        if ($lastPlayed === $today) {
            $user->current_streak = max(1, (int) $user->current_streak);
        } elseif ($lastPlayed === $yesterday) {
            $user->current_streak = max(1, (int) $user->current_streak + 1);
        } else {
            $user->current_streak = 1;
        }

        $user->longest_streak = max((int) $user->longest_streak, (int) $user->current_streak);
        $user->last_played_date = $today;
    }

    /**
     * Evaluate badge rules and unlock any newly earned badges.
     *
     * @return array<int, array{slug:string,name:string,xp_bonus:int}>
     */
    public function evaluateAndUnlockBadges(User $user, ?QuizAttempt $latestAttempt = null): array
    {
        $ownedBadgeIds = $user->badges()->pluck('badges.id')->all();
        $allBadges = Badge::all()->keyBy('slug');

        if ($allBadges->isEmpty()) {
            return [];
        }

        $completedCount = $user->attempts()
            ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_EXPIRED])
            ->count();

        $maxComboEver = max(
            (int) ($latestAttempt?->max_combo ?? 0),
            (int) $user->attempts()->max('max_combo')
        );

        $hasThreeStars = ($latestAttempt !== null && (int) $latestAttempt->stars >= 3)
            || $user->attempts()->where('stars', '>=', 3)->exists();

        $hasPassedTryout = ($latestAttempt !== null && $latestAttempt->isTryout() && $latestAttempt->passed_passing_grade)
            || $user->attempts()
                ->where('mode', QuizAttempt::MODE_TRYOUT)
                ->where('passed_passing_grade', true)
                ->exists();

        $checks = [
            'langkah-pertama' => $completedCount >= 1,
            'pejuang-combo' => $maxComboEver >= 5,
            'bintang-sempurna' => $hasThreeStars,
            'lulus-passing-grade' => $hasPassedTryout,
            'konsisten-3-hari' => (int) $user->current_streak >= 3,
            'konsisten-7-hari' => (int) $user->current_streak >= 7,
            'master-skd' => $completedCount >= 10,
            'pangkat-analis' => (int) $user->level >= 5,
        ];

        $unlocked = [];
        $now = now();

        foreach ($checks as $slug => $eligible) {
            if (! $eligible) {
                continue;
            }

            /** @var Badge|null $badge */
            $badge = $allBadges->get($slug);
            if ($badge === null || in_array($badge->id, $ownedBadgeIds, true)) {
                continue;
            }

            $user->badges()->attach($badge->id, ['unlocked_at' => $now]);
            $ownedBadgeIds[] = $badge->id;
            $unlocked[] = [
                'slug' => $badge->slug,
                'name' => $badge->name,
                'xp_bonus' => (int) $badge->xp_bonus,
            ];
        }

        return $unlocked;
    }

    /**
     * Claim all guest attempts tied to the guest_token_hash onto the authenticated user.
     */
    public function claimGuestAttempts(User $user, ?string $guestTokenHash): int
    {
        if (! is_string($guestTokenHash) || $guestTokenHash === '') {
            return 0;
        }

        return DB::transaction(function () use ($user, $guestTokenHash): int {
            $guestAttempts = QuizAttempt::query()
                ->whereNull('user_id')
                ->where('guest_token_hash', $guestTokenHash)
                ->lockForUpdate()
                ->get();

            if ($guestAttempts->isEmpty()) {
                return 0;
            }

            $claimedXp = 0;
            $hadCompleted = false;

            foreach ($guestAttempts as $attempt) {
                $attempt->forceFill([
                    'user_id' => $user->id,
                    'guest_token_hash' => null,
                ])->save();

                if ($attempt->isCompleted()) {
                    $claimedXp += max(0, (int) $attempt->xp_earned);
                    $hadCompleted = true;
                }
            }

            if ($hadCompleted) {
                $user->xp = max(0, (int) $user->xp) + $claimedXp;
                $this->updateDailyStreak($user);
                $user->level = $this->levelFromXp((int) $user->xp);
                $user->rank_title = $this->rankTitleForLevel((int) $user->level);
                $user->save();

                $unlocked = $this->evaluateAndUnlockBadges($user);
                if (count($unlocked) > 0) {
                    $bonusXp = array_sum(array_column($unlocked, 'xp_bonus'));
                    if ($bonusXp > 0) {
                        $user->xp = (int) $user->xp + $bonusXp;
                        $user->level = $this->levelFromXp((int) $user->xp);
                        $user->rank_title = $this->rankTitleForLevel((int) $user->level);
                        $user->save();
                    }
                }
            }

            return $guestAttempts->count();
        });
    }
}

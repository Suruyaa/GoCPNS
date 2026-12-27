<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\QuizScoringService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuizScoringAndGamificationTest extends TestCase
{
    use RefreshDatabase;

    private Category $twk;
    private Category $tkp;
    private Topic $twkTopic;
    private Topic $tkpTopic;

    protected function setUp(): void
    {
        parent::setUp();

        $this->twk = Category::create([
            'slug' => 'twk',
            'name' => 'Tes Wawasan Kebangsaan',
            'short_name' => 'TWK',
            'description' => 'Materi dan latihan TWK CPNS.',
            'passing_grade' => 65,
            'question_count_tryout' => 30,
            'accent_hex' => '#1E3A5F',
            'seo_title' => 'Latihan Soal TWK CPNS',
            'seo_description' => 'Bank soal TWK CPNS lengkap pembahasan.',
            'sort_order' => 1,
        ]);

        $this->tkp = Category::create([
            'slug' => 'tkp',
            'name' => 'Tes Karakteristik Pribadi',
            'short_name' => 'TKP',
            'description' => 'Materi dan latihan TKP CPNS.',
            'passing_grade' => 166,
            'question_count_tryout' => 45,
            'accent_hex' => '#15803D',
            'seo_title' => 'Latihan Soal TKP CPNS',
            'seo_description' => 'Bank soal TKP CPNS bobot 1 sampai 5.',
            'sort_order' => 3,
        ]);

        $this->twkTopic = Topic::create([
            'category_id' => $this->twk->id,
            'slug' => 'pancasila',
            'name' => 'Pancasila',
            'stage_number' => 1,
            'summary' => 'Nilai dasar dan pengamalan Pancasila.',
            'seo_title' => 'Latihan TWK Pancasila',
            'seo_description' => 'Latihan soal TWK materi Pancasila.',
            'estimated_minutes' => 10,
            'is_published' => true,
        ]);

        $this->tkpTopic = Topic::create([
            'category_id' => $this->tkp->id,
            'slug' => 'pelayanan-publik',
            'name' => 'Pelayanan Publik',
            'stage_number' => 1,
            'summary' => 'Etika dan respons cepat pelayanan publik ASN.',
            'seo_title' => 'Latihan TKP Pelayanan Publik',
            'seo_description' => 'Latihan soal TKP Pelayanan Publik.',
            'estimated_minutes' => 10,
            'is_published' => true,
        ]);
    }

    private function createTwkQuestions(int $count = 6): array
    {
        $questions = [];
        for ($i = 1; $i <= $count; $i++) {
            $questions[] = Question::create([
                'category_id' => $this->twk->id,
                'topic_id' => $this->twkTopic->id,
                'difficulty' => 'sedang',
                'stem' => "Pertanyaan TWK nomor {$i} mengenai nilai dasar Pancasila.",
                'options' => [
                    ['key' => 'A', 'text' => 'Pilihan A'],
                    ['key' => 'B', 'text' => 'Pilihan B'],
                    ['key' => 'C', 'text' => 'Pilihan C'],
                    ['key' => 'D', 'text' => 'Pilihan D'],
                    ['key' => 'E', 'text' => 'Pilihan E'],
                ],
                'correct_option' => 'A',
                'tkp_scores' => null,
                'explanation' => "Pembahasan resmi TWK nomor {$i}.",
                'source_label' => 'Modul TWK CPNS',
                'is_tryout_pool' => true,
                'is_published' => true,
            ]);
        }

        return $questions;
    }

    private function createTkpQuestions(int $count = 5): array
    {
        $questions = [];
        for ($i = 1; $i <= $count; $i++) {
            $questions[] = Question::create([
                'category_id' => $this->tkp->id,
                'topic_id' => $this->tkpTopic->id,
                'difficulty' => 'sedang',
                'stem' => "Kasus pelayanan publik nomor {$i} untuk ASN.",
                'options' => [
                    ['key' => 'A', 'text' => 'Solusi terbaik dan proaktif'],
                    ['key' => 'B', 'text' => 'Solusi cukup baik'],
                    ['key' => 'C', 'text' => 'Solusi netral'],
                    ['key' => 'D', 'text' => 'Solusi kurang sigap'],
                    ['key' => 'E', 'text' => 'Menolak melayani'],
                ],
                'correct_option' => null,
                'tkp_scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'explanation' => "Pembahasan bobot TKP nomor {$i}.",
                'source_label' => 'Modul TKP CPNS',
                'is_tryout_pool' => true,
                'is_published' => true,
            ]);
        }

        return $questions;
    }

    public function test_twk_stage_scoring_awards_5_for_correct_and_0_for_wrong_with_combo_xp(): void
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $questions = $this->createTwkQuestions(6);

        $startResponse = $this->actingAs($user)
            ->post(route('quiz.start', ['category' => 'twk', 'topic' => 'pancasila']));

        $startResponse->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();
        $this->assertEquals('stage', $attempt->mode);
        $this->assertEquals($user->id, $attempt->user_id);

        $orderedIds = $attempt->question_ids;
        $this->assertCount(6, $orderedIds);

        // Answer first 5 correctly (builds combo 1 -> 2 -> 3 (1.5x) -> 4 (1.5x) -> 5 (2.0x)), last 1 wrong
        for ($idx = 0; $idx < 5; $idx++) {
            $resp = $this->actingAs($user)->postJson(
                route('api.attempts.answer', ['attempt' => $attempt->uuid]),
                [
                    'question_id' => $orderedIds[$idx],
                    'selected_option' => 'A',
                ]
            );

            $resp->assertOk()
                ->assertJsonPath('is_correct', true)
                ->assertJsonPath('points_awarded', 5);
        }

        // 6th question wrong -> 0 points
        $wrongResp = $this->actingAs($user)->postJson(
            route('api.attempts.answer', ['attempt' => $attempt->uuid]),
            [
                'question_id' => $orderedIds[5],
                'selected_option' => 'B',
            ]
        );

        $wrongResp->assertOk()
            ->assertJsonPath('is_correct', false)
            ->assertJsonPath('points_awarded', 0);

        $finishResp = $this->actingAs($user)->postJson(
            route('api.attempts.finish', ['attempt' => $attempt->uuid])
        );
        $finishResp->assertOk();

        $attempt->refresh();
        $user->refresh();

        $this->assertEquals('completed', $attempt->status);
        $this->assertEquals(5, $attempt->correct_count);
        $this->assertEquals(25, $attempt->score_total);
        $this->assertGreaterThanOrEqual(5, $attempt->max_combo);
        $this->assertGreaterThan(0, $attempt->xp_earned);
        $this->assertEquals($attempt->xp_earned, $user->xp);
        $this->assertGreaterThanOrEqual(1, $user->current_streak);
    }

    public function test_tkp_scoring_uses_1_to_5_option_weights(): void
    {
        $user = User::create([
            'name' => 'Siti Aminah',
            'username' => 'sitiaminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->createTkpQuestions(5);

        $this->actingAs($user)
            ->post(route('quiz.start', ['category' => 'tkp', 'topic' => 'pelayanan-publik']))
            ->assertRedirect();

        $attempt = QuizAttempt::firstOrFail();
        $orderedIds = $attempt->question_ids;
        $choices = ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1];
        $keys = array_keys($choices);

        foreach ($orderedIds as $i => $qId) {
            $opt = $keys[$i];
            $expectedPts = $choices[$opt];

            $resp = $this->actingAs($user)->postJson(
                route('api.attempts.answer', ['attempt' => $attempt->uuid]),
                [
                    'question_id' => $qId,
                    'selected_option' => $opt,
                ]
            );

            $resp->assertOk()
                ->assertJsonPath('points_awarded', $expectedPts);
        }

        $this->actingAs($user)
            ->postJson(route('api.attempts.finish', ['attempt' => $attempt->uuid]))
            ->assertOk();

        $attempt->refresh();
        // 5 + 4 + 3 + 2 + 1 = 15
        $this->assertEquals(15, $attempt->score_total);
    }

    public function test_pangkat_asn_level_titles_and_daily_streak_and_badge_unlock(): void
    {
        $gamification = app(GamificationService::class);

        $this->assertSame('Calon Pejuang', $gamification->rankTitleForLevel(1));
        $this->assertSame('Calon Pejuang', $gamification->rankTitleForLevel(2));
        $this->assertSame('Pelamar Siaga', $gamification->rankTitleForLevel(3));
        $this->assertSame('Analis Muda', $gamification->rankTitleForLevel(5));
        $this->assertSame('Pranata Ahli', $gamification->rankTitleForLevel(8));
        $this->assertSame('Kepala Bidang', $gamification->rankTitleForLevel(11));
        $this->assertSame('Pejabat Utama Nusantara', $gamification->rankTitleForLevel(15));

        Badge::create([
            'slug' => 'langkah-pertama',
            'name' => 'Langkah Pertama',
            'description' => 'Menyelesaikan sesi latihan pertama.',
            'icon_key' => 'compass',
            'xp_bonus' => 25,
        ]);

        $user = User::create([
            'name' => 'Raka Pratama',
            'username' => 'rakapratama',
            'email' => 'raka@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        // Day 1 in Asia/Jakarta
        Carbon::setTestNow(Carbon::create(2026, 12, 20, 10, 0, 0, 'Asia/Jakarta'));
        $gamification->updateDailyStreak($user);
        $user->save();
        $user->refresh();
        $this->assertEquals(1, $user->current_streak);
        $this->assertEquals(1, $user->longest_streak);

        // Same day again -> streak unchanged
        Carbon::setTestNow(Carbon::create(2026, 12, 20, 18, 0, 0, 'Asia/Jakarta'));
        $gamification->updateDailyStreak($user);
        $user->save();
        $user->refresh();
        $this->assertEquals(1, $user->current_streak);

        // Next consecutive day -> streak 2
        Carbon::setTestNow(Carbon::create(2026, 12, 21, 9, 0, 0, 'Asia/Jakarta'));
        $gamification->updateDailyStreak($user);
        $user->save();
        $user->refresh();
        $this->assertEquals(2, $user->current_streak);
        $this->assertEquals(2, $user->longest_streak);

        // Skip 2 days -> resets to 1, keeps longest = 2
        Carbon::setTestNow(Carbon::create(2026, 12, 24, 9, 0, 0, 'Asia/Jakarta'));
        $gamification->updateDailyStreak($user);
        $user->save();
        $user->refresh();
        $this->assertEquals(1, $user->current_streak);
        $this->assertEquals(2, $user->longest_streak);

        Carbon::setTestNow();

        // Badge unlock upon completing first attempt
        $this->createTwkQuestions(2);
        $this->actingAs($user)
            ->post(route('quiz.start', ['category' => 'twk', 'topic' => 'pancasila']))
            ->assertRedirect();
        $attempt = QuizAttempt::latest('id')->firstOrFail();
        foreach ($attempt->question_ids as $qId) {
            $this->actingAs($user)->postJson(
                route('api.attempts.answer', ['attempt' => $attempt->uuid]),
                ['question_id' => $qId, 'selected_option' => 'A']
            )->assertOk();
        }
        $this->actingAs($user)
            ->postJson(route('api.attempts.finish', ['attempt' => $attempt->uuid]))
            ->assertOk();

        $this->assertTrue(
            $user->badges()->where('slug', 'langkah-pertama')->exists(),
            'Expected langkah-pertama badge to unlock after first completed stage.'
        );
    }

    public function test_guest_attempt_is_claimed_by_user_upon_registration(): void
    {
        $this->createTwkQuestions(3);

        // Start stage as guest with deterministic valid 64-char alphanumeric cookie
        $guestToken = str_repeat('G', 64);

        $startResp = $this->withCookie('gocpns_guest', $guestToken)
            ->post(route('quiz.start', ['category' => 'twk', 'topic' => 'pancasila']));
        $startResp->assertRedirect();

        $attempt = QuizAttempt::firstOrFail();
        $this->assertNull($attempt->user_id);
        $this->assertSame(hash('sha256', $guestToken), $attempt->guest_token_hash);

        foreach ($attempt->question_ids as $qId) {
            $this->withCredentials()
                ->withCookie('gocpns_guest', $guestToken)
                ->postJson(route('api.attempts.answer', ['attempt' => $attempt->uuid]), [
                    'question_id' => $qId,
                    'selected_option' => 'A',
                ])->assertOk();
        }

        $this->withCredentials()
            ->withCookie('gocpns_guest', $guestToken)
            ->postJson(route('api.attempts.finish', ['attempt' => $attempt->uuid]))
            ->assertOk();

        $attempt->refresh();
        $guestXp = $attempt->xp_earned;
        $this->assertGreaterThan(0, $guestXp);

        // Register a new account in the same guest cookie context
        $regResp = $this->withCookie('gocpns_guest', $guestToken)
            ->post(route('register.submit'), [
                'name' => 'Pejuang Baru',
                'username' => 'pejuangbaru',
                'email' => 'pejuang@example.com',
                'password' => 'Rahasia123!',
                'password_confirmation' => 'Rahasia123!',
            ]);
        $regResp->assertRedirect();

        $user = User::where('email', 'pejuang@example.com')->firstOrFail();
        $attempt->refresh();

        $this->assertEquals($user->id, $attempt->user_id);
        $this->assertNull($attempt->guest_token_hash);
        $this->assertGreaterThanOrEqual($guestXp, $user->xp);
    }
}

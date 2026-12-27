<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TryoutCatBknTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $twk;
    private Category $tiu;
    private Category $tkp;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        $this->user = User::create([
            'name' => 'Peserta CAT',
            'username' => 'pesertacat',
            'email' => 'cat@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->twk = Category::create([
            'slug' => 'twk',
            'name' => 'Tes Wawasan Kebangsaan',
            'short_name' => 'TWK',
            'description' => 'TWK SKD',
            'passing_grade' => 65,
            'question_count_tryout' => 30,
            'accent_hex' => '#1E3A5F',
            'seo_title' => 'TWK',
            'seo_description' => 'TWK',
            'sort_order' => 1,
        ]);

        $this->tiu = Category::create([
            'slug' => 'tiu',
            'name' => 'Tes Intelegensia Umum',
            'short_name' => 'TIU',
            'description' => 'TIU SKD',
            'passing_grade' => 80,
            'question_count_tryout' => 35,
            'accent_hex' => '#1E3A5F',
            'seo_title' => 'TIU',
            'seo_description' => 'TIU',
            'sort_order' => 2,
        ]);

        $this->tkp = Category::create([
            'slug' => 'tkp',
            'name' => 'Tes Karakteristik Pribadi',
            'short_name' => 'TKP',
            'description' => 'TKP SKD',
            'passing_grade' => 166,
            'question_count_tryout' => 45,
            'accent_hex' => '#15803D',
            'seo_title' => 'TKP',
            'seo_description' => 'TKP',
            'sort_order' => 3,
        ]);

        $twkTopic = Topic::create([
            'category_id' => $this->twk->id,
            'slug' => 'twk-pool',
            'name' => 'Pool TWK',
            'stage_number' => 1,
            'summary' => 'Pool TWK',
            'seo_title' => 'Pool TWK',
            'seo_description' => 'Pool TWK',
            'estimated_minutes' => 15,
            'is_published' => true,
        ]);

        $tiuTopic = Topic::create([
            'category_id' => $this->tiu->id,
            'slug' => 'tiu-pool',
            'name' => 'Pool TIU',
            'stage_number' => 1,
            'summary' => 'Pool TIU',
            'seo_title' => 'Pool TIU',
            'seo_description' => 'Pool TIU',
            'estimated_minutes' => 15,
            'is_published' => true,
        ]);

        $tkpTopic = Topic::create([
            'category_id' => $this->tkp->id,
            'slug' => 'tkp-pool',
            'name' => 'Pool TKP',
            'stage_number' => 1,
            'summary' => 'Pool TKP',
            'seo_title' => 'Pool TKP',
            'seo_description' => 'Pool TKP',
            'estimated_minutes' => 15,
            'is_published' => true,
        ]);

        $options = [
            ['key' => 'A', 'text' => 'Opsi A'],
            ['key' => 'B', 'text' => 'Opsi B'],
            ['key' => 'C', 'text' => 'Opsi C'],
            ['key' => 'D', 'text' => 'Opsi D'],
            ['key' => 'E', 'text' => 'Opsi E'],
        ];

        for ($i = 1; $i <= 35; $i++) {
            Question::create([
                'category_id' => $this->twk->id,
                'topic_id' => $twkTopic->id,
                'difficulty' => 'sedang',
                'stem' => "Soal CAT TWK #{$i}",
                'options' => $options,
                'correct_option' => 'A',
                'tkp_scores' => null,
                'explanation' => "Pembahasan CAT TWK #{$i}",
                'source_label' => 'Pool CAT TWK',
                'is_tryout_pool' => true,
                'is_published' => true,
            ]);
        }

        for ($i = 1; $i <= 40; $i++) {
            Question::create([
                'category_id' => $this->tiu->id,
                'topic_id' => $tiuTopic->id,
                'difficulty' => 'sedang',
                'stem' => "Soal CAT TIU #{$i}",
                'options' => $options,
                'correct_option' => 'B',
                'tkp_scores' => null,
                'explanation' => "Pembahasan CAT TIU #{$i}",
                'source_label' => 'Pool CAT TIU',
                'is_tryout_pool' => true,
                'is_published' => true,
            ]);
        }

        for ($i = 1; $i <= 50; $i++) {
            Question::create([
                'category_id' => $this->tkp->id,
                'topic_id' => $tkpTopic->id,
                'difficulty' => 'sedang',
                'stem' => "Soal CAT TKP #{$i}",
                'options' => $options,
                'correct_option' => null,
                'tkp_scores' => ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1],
                'explanation' => "Pembahasan CAT TKP #{$i}",
                'source_label' => 'Pool CAT TKP',
                'is_tryout_pool' => true,
                'is_published' => true,
            ]);
        }
    }

    public function test_cat_tryout_generates_exact_110_questions_30_twk_35_tiu_45_tkp(): void
    {
        $response = $this->actingAs($this->user)->post(route('tryout.start'));
        $response->assertRedirect();

        $attempt = QuizAttempt::firstOrFail();
        $this->assertEquals('tryout_cat', $attempt->mode);
        $this->assertEquals(110, $attempt->total_questions);
        $this->assertCount(110, $attempt->question_ids);
        $this->assertNotNull($attempt->expires_at);
        $this->assertEqualsWithDelta(100, $attempt->started_at->diffInMinutes($attempt->expires_at), 1);

        $counts = Question::whereIn('id', $attempt->question_ids)
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $this->assertEquals(30, $counts[$this->twk->id]);
        $this->assertEquals(35, $counts[$this->tiu->id]);
        $this->assertEquals(45, $counts[$this->tkp->id]);
    }

    public function test_passing_grade_bkn_verdict_passes_when_all_three_categories_meet_threshold(): void
    {
        $this->actingAs($this->user)->post(route('tryout.start'))->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();

        $questions = Question::with('category')
            ->whereIn('id', $attempt->question_ids)
            ->get()
            ->keyBy('id');

        $twkCorrect = 0;
        $tiuCorrect = 0;

        foreach ($attempt->question_ids as $qId) {
            $q = $questions[$qId];
            $slug = $q->category->slug;

            if ($slug === 'twk') {
                // 13 * 5 = 65 (exact passing grade)
                $opt = $twkCorrect < 13 ? 'A' : 'E';
                $twkCorrect++;
            } elseif ($slug === 'tiu') {
                // 16 * 5 = 80 (exact passing grade)
                $opt = $tiuCorrect < 16 ? 'B' : 'E';
                $tiuCorrect++;
            } else {
                // 45 * 4 = 180 (>= 166)
                $opt = 'B';
            }

            $this->actingAs($this->user)->postJson(
                route('api.attempts.answer', ['attempt' => $attempt->uuid]),
                ['question_id' => $qId, 'selected_option' => $opt]
            )->assertOk();
        }

        $this->actingAs($this->user)
            ->postJson(route('api.attempts.finish', ['attempt' => $attempt->uuid]))
            ->assertOk();

        $attempt->refresh();
        $this->assertEquals(65, $attempt->score_twk);
        $this->assertEquals(80, $attempt->score_tiu);
        $this->assertEquals(180, $attempt->score_tkp);
        $this->assertEquals(325, $attempt->score_total);
        $this->assertTrue((bool) $attempt->passed_passing_grade);
        $this->assertGreaterThanOrEqual(350, $attempt->xp_earned);
    }

    public function test_passing_grade_bkn_fails_if_single_category_is_below_threshold(): void
    {
        $this->actingAs($this->user)->post(route('tryout.start'))->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();

        $questions = Question::with('category')
            ->whereIn('id', $attempt->question_ids)
            ->get()
            ->keyBy('id');

        $twkCorrect = 0;

        foreach ($attempt->question_ids as $qId) {
            $q = $questions[$qId];
            $slug = $q->category->slug;

            if ($slug === 'twk') {
                // 12 * 5 = 60 (< 65 -> FAIL)
                $opt = $twkCorrect < 12 ? 'A' : 'E';
                $twkCorrect++;
            } elseif ($slug === 'tiu') {
                // All 35 correct = 175
                $opt = 'B';
            } else {
                // All 45 * 5 = 225
                $opt = 'A';
            }

            $this->actingAs($this->user)->postJson(
                route('api.attempts.answer', ['attempt' => $attempt->uuid]),
                ['question_id' => $qId, 'selected_option' => $opt]
            )->assertOk();
        }

        $this->actingAs($this->user)
            ->postJson(route('api.attempts.finish', ['attempt' => $attempt->uuid]))
            ->assertOk();

        $attempt->refresh();
        $this->assertEquals(60, $attempt->score_twk);
        $this->assertEquals(175, $attempt->score_tiu);
        $this->assertEquals(225, $attempt->score_tkp);
        $this->assertFalse((bool) $attempt->passed_passing_grade);
    }

    public function test_ragu_ragu_flag_toggles_on_tryout_question(): void
    {
        $this->actingAs($this->user)->post(route('tryout.start'))->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();
        $firstQId = $attempt->question_ids[0];

        $flagOn = $this->actingAs($this->user)->postJson(
            route('api.attempts.flag', ['attempt' => $attempt->uuid]),
            ['question_id' => $firstQId]
        );
        $flagOn->assertOk()->assertJsonPath('is_flagged', true);

        $flagOff = $this->actingAs($this->user)->postJson(
            route('api.attempts.flag', ['attempt' => $attempt->uuid]),
            ['question_id' => $firstQId]
        );
        $flagOff->assertOk()->assertJsonPath('is_flagged', false);
    }

    public function test_server_rejects_answers_submitted_after_tryout_expiration(): void
    {
        $this->actingAs($this->user)->post(route('tryout.start'))->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();

        // Force expiration beyond the 15-second grace window
        $attempt->update([
            'expires_at' => now()->subSeconds(30),
        ]);

        $resp = $this->actingAs($this->user)->postJson(
            route('api.attempts.answer', ['attempt' => $attempt->uuid]),
            [
                'question_id' => $attempt->question_ids[0],
                'selected_option' => 'A',
            ]
        );

        $this->assertTrue(
            in_array($resp->getStatusCode(), [403, 410, 422], true),
            "Expected expired attempt rejection (403/410/422), got {$resp->getStatusCode()}"
        );
    }
}

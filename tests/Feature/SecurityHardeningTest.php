<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LibraryResource;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private Category $twk;
    private Topic $topic;
    private Question $question;

    protected function setUp(): void
    {
        parent::setUp();

        $this->twk = Category::create([
            'slug' => 'twk',
            'name' => 'Tes Wawasan Kebangsaan',
            'short_name' => 'TWK',
            'description' => 'TWK',
            'passing_grade' => 65,
            'question_count_tryout' => 30,
            'accent_hex' => '#1E3A5F',
            'seo_title' => 'TWK',
            'seo_description' => 'TWK',
            'sort_order' => 1,
        ]);

        $this->topic = Topic::create([
            'category_id' => $this->twk->id,
            'slug' => 'uud-1945',
            'name' => 'UUD 1945',
            'stage_number' => 1,
            'summary' => 'Konstitusi RI',
            'seo_title' => 'UUD 1945',
            'seo_description' => 'UUD 1945',
            'estimated_minutes' => 10,
            'is_published' => true,
        ]);

        $this->question = Question::create([
            'category_id' => $this->twk->id,
            'topic_id' => $this->topic->id,
            'difficulty' => 'sedang',
            'stem' => 'Pasal berapa dalam UUD 1945 yang mengatur kedaulatan rakyat?',
            'options' => [
                ['key' => 'A', 'text' => 'Pasal 1 ayat 2'],
                ['key' => 'B', 'text' => 'Pasal 2 ayat 1'],
                ['key' => 'C', 'text' => 'Pasal 3 ayat 1'],
                ['key' => 'D', 'text' => 'Pasal 4 ayat 1'],
                ['key' => 'E', 'text' => 'Pasal 5 ayat 1'],
            ],
            'correct_option' => 'A',
            'tkp_scores' => null,
            'explanation' => 'SECRET_EXPLANATION_CANARY_98765',
            'source_label' => 'UUD 1945',
            'is_tryout_pool' => true,
            'is_published' => true,
        ]);
    }

    public function test_question_model_and_quiz_arena_never_leak_answer_keys_before_submission(): void
    {
        $serialized = $this->question->toArray();
        $this->assertArrayNotHasKey('correct_option', $serialized);
        $this->assertArrayNotHasKey('tkp_scores', $serialized);
        $this->assertArrayNotHasKey('explanation', $serialized);

        $user = User::create([
            'name' => 'User A',
            'username' => 'usera',
            'email' => 'usera@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->actingAs($user)
            ->post(route('quiz.start', ['category' => 'twk', 'topic' => 'uud-1945']))
            ->assertRedirect();

        $attempt = QuizAttempt::firstOrFail();

        $arenaResp = $this->actingAs($user)
            ->get(route('quiz.play', ['attempt' => $attempt->uuid]));

        $arenaResp->assertOk();
        $html = $arenaResp->getContent();

        $this->assertStringNotContainsString('correct_option', $html);
        $this->assertStringNotContainsString('tkp_scores', $html);
        $this->assertStringNotContainsString('SECRET_EXPLANATION_CANARY_98765', $html);

        // Tryout CAT mode must also NEVER leak answer keys even after submitting an answer before finish
        $tryoutAttempt = QuizAttempt::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'guest_token_hash' => null,
            'mode' => QuizAttempt::MODE_TRYOUT,
            'topic_id' => null,
            'question_ids' => [$this->question->id],
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
            'started_at' => now(),
            'expires_at' => now()->addMinutes(100),
            'total_questions' => 1,
        ]);

        $tryoutAnswerResp = $this->actingAs($user)->postJson(
            route('api.attempts.answer', ['attempt' => $tryoutAttempt->uuid]),
            [
                'question_id' => $this->question->id,
                'selected_option' => 'A',
            ]
        );

        $tryoutAnswerResp->assertOk()
            ->assertJsonMissingPath('correct_option')
            ->assertJsonMissingPath('tkp_scores')
            ->assertJsonMissingPath('explanation')
            ->assertJsonMissingPath('is_correct')
            ->assertJsonMissingPath('points_awarded');
    }

    public function test_idor_protection_blocks_other_users_and_guests_with_403(): void
    {
        $userA = User::create([
            'name' => 'User A',
            'username' => 'usera_idor',
            'email' => 'a@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $userB = User::create([
            'name' => 'User B',
            'username' => 'userb_idor',
            'email' => 'b@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->actingAs($userA)
            ->post(route('quiz.start', ['category' => 'twk', 'topic' => 'uud-1945']))
            ->assertRedirect();

        $attemptA = QuizAttempt::firstOrFail();

        // User B must be blocked from viewing, answering, flagging, and finishing Attempt A
        $this->actingAs($userB)
            ->get(route('quiz.play', ['attempt' => $attemptA->uuid]))
            ->assertForbidden();

        $this->actingAs($userB)
            ->postJson(route('api.attempts.answer', ['attempt' => $attemptA->uuid]), [
                'question_id' => $this->question->id,
                'selected_option' => 'A',
            ])
            ->assertForbidden();

        $this->actingAs($userB)
            ->postJson(route('api.attempts.finish', ['attempt' => $attemptA->uuid]))
            ->assertForbidden();

        // Guest B (unauthenticated, fresh cookie) must also get 403 on User A's attempt
        $this->app['auth']->logout();
        $this->get(route('quiz.play', ['attempt' => $attemptA->uuid]))
            ->assertForbidden();
    }

    public function test_idor_protection_blocks_guest_b_from_guest_a_attempt(): void
    {
        $guestAToken = str_repeat('A', 64);
        $guestBToken = str_repeat('B', 64);

        // Guest A creates an attempt
        $guestA = QuizAttempt::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => null,
            'guest_token_hash' => hash('sha256', $guestAToken),
            'mode' => 'stage',
            'topic_id' => $this->topic->id,
            'question_ids' => [$this->question->id],
            'status' => 'in_progress',
            'started_at' => now(),
            'total_questions' => 1,
        ]);

        // Guest B with different valid 64-char alphanumeric guest token must receive 403
        $this->withCookie('gocpns_guest', $guestBToken)
            ->get(route('quiz.play', ['attempt' => $guestA->uuid]))
            ->assertForbidden();

        $this->withCredentials()
            ->withCookie('gocpns_guest', $guestBToken)
            ->postJson(route('api.attempts.answer', ['attempt' => $guestA->uuid]), [
                'question_id' => $this->question->id,
                'selected_option' => 'A',
            ])
            ->assertForbidden();
    }

    public function test_library_stream_rejects_path_traversal_and_dangerous_executables(): void
    {
        $traversal = LibraryResource::create([
            'slug' => 'malicious-traversal',
            'title' => 'Traversal Attempt',
            'original_filename' => 'passwd',
            'relative_path' => '../../../../etc/passwd',
            'category_slug' => 'twk',
            'format_type' => 'document',
            'mime_type' => 'text/plain',
            'file_size_bytes' => 123,
            'sha256_hash' => hash('sha256', 'traversal'),
            'text_excerpt' => 'test',
            'is_published' => true,
        ]);

        $exe = LibraryResource::create([
            'slug' => 'malicious-exe',
            'title' => 'Dangerous Exe',
            'original_filename' => 'setup.exe',
            'relative_path' => 'setup.exe',
            'category_slug' => 'twk',
            'format_type' => 'archive',
            'mime_type' => 'application/x-msdownload',
            'file_size_bytes' => 123,
            'sha256_hash' => hash('sha256', 'exe'),
            'text_excerpt' => 'test',
            'is_published' => true,
        ]);

        $resp1 = $this->get(route('library.stream', ['resource' => $traversal->slug]));
        $this->assertTrue(in_array($resp1->getStatusCode(), [403, 404], true));

        $resp2 = $this->get(route('library.stream', ['resource' => $exe->slug]));
        $this->assertTrue(in_array($resp2->getStatusCode(), [403, 404], true));

        $resp3 = $this->get('/arsip/..%2F..%2Fetc%2Fpasswd/berkas');
        $this->assertTrue(in_array($resp3->getStatusCode(), [400, 403, 404], true));
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $resp = $this->get(route('home'));
        $resp->assertOk();

        $resp->assertHeader('X-Frame-Options', 'DENY');
        $resp->assertHeader('X-Content-Type-Options', 'nosniff');
        $resp->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotNull($resp->headers->get('Content-Security-Policy'));
        $this->assertNotNull($resp->headers->get('Permissions-Policy'));
    }

    public function test_csrf_middleware_protects_state_changing_routes(): void
    {
        $route = app('router')->getRoutes()->getByName('api.attempts.answer');
        $this->assertNotNull($route);

        $middleware = $route->gatherMiddleware();
        $hasWebOrCsrf = collect($middleware)->contains(function (string $mw): bool {
            return $mw === 'web'
                || str_contains($mw, 'VerifyCsrfToken')
                || str_contains($mw, 'ValidateCsrfToken');
        });

        $this->assertTrue($hasWebOrCsrf, 'API v1 attempt routes must run under web/CSRF middleware.');
    }

    public function test_login_endpoint_is_rate_limited_after_5_attempts(): void
    {
        User::create([
            'name' => 'Rate Limit User',
            'username' => 'ratelimituser',
            'email' => 'limit@example.com',
            'password' => Hash::make('CorrectPass123!'),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $resp = $this->post(route('login.submit'), [
                'email' => 'limit@example.com',
                'password' => 'WrongPass!',
            ]);
            $this->assertNotEquals(429, $resp->getStatusCode(), "Attempt {$i} should not be rate limited yet.");
        }

        $blocked = $this->post(route('login.submit'), [
            'email' => 'limit@example.com',
            'password' => 'WrongPass!',
        ]);
        $blocked->assertStatus(429);
    }
}

<?php

namespace App\Providers;

use App\Models\QuizAttempt;
use App\Policies\QuizAttemptPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        $this->configureRateLimiting();
        $this->registerPolicies();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('auth-login', function (Request $request): Limit {
            $email = Str::lower((string) $request->input('email', ''));

            return Limit::perMinute(5)
                ->by($request->ip().'|'.$email);
        });

        RateLimiter::for('auth-register', function (Request $request): Limit {
            return Limit::perMinute(3)
                ->by((string) $request->ip());
        });

        RateLimiter::for('quiz-start', function (Request $request): Limit {
            return Limit::perMinute(20)
                ->by($this->actorKey($request));
        });

        RateLimiter::for('quiz-answer', function (Request $request): Limit {
            return Limit::perMinute(240)
                ->by($this->actorKey($request));
        });

        RateLimiter::for('library-stream', function (Request $request): Limit {
            return Limit::perMinute(60)
                ->by($request->user()?->getAuthIdentifier()
                    ? 'u:'.$request->user()->getAuthIdentifier()
                    : 'ip:'.$request->ip());
        });
    }

    private function registerPolicies(): void
    {
        if (class_exists(QuizAttempt::class) && class_exists(QuizAttemptPolicy::class)) {
            Gate::policy(QuizAttempt::class, QuizAttemptPolicy::class);
        }
    }

    private function actorKey(Request $request): string
    {
        if ($request->user()?->getAuthIdentifier()) {
            return 'u:'.$request->user()->getAuthIdentifier();
        }

        $guestHash = $request->attributes->get('guest_token_hash');
        if (is_string($guestHash) && $guestHash !== '') {
            return 'g:'.$guestHash;
        }

        return 'ip:'.$request->ip();
    }
}

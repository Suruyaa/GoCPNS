<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestToken
{
    public const COOKIE_NAME = 'gocpns_guest';

    public const TOKEN_LENGTH = 64;

    public function handle(Request $request, Closure $next): Response
    {
        $cookieName = (string) config('gocpns.guest_cookie.name', self::COOKIE_NAME);
        $tokenLength = (int) config('gocpns.guest_cookie.length', self::TOKEN_LENGTH);
        $ttlMinutes = (int) config('gocpns.guest_cookie.ttl_minutes', 60 * 24 * 365);

        $existingToken = $request->cookie($cookieName);
        $isValidToken = is_string($existingToken)
            && strlen($existingToken) === $tokenLength
            && ctype_alnum($existingToken);

        $token = $isValidToken ? $existingToken : Str::random($tokenLength);
        $tokenHash = hash('sha256', $token);

        $request->attributes->set('guest_token', $token);
        $request->attributes->set('guest_token_hash', $tokenHash);

        if (! $isValidToken) {
            Cookie::queue(cookie(
                name: $cookieName,
                value: $token,
                minutes: $ttlMinutes,
                path: (string) config('session.path', '/'),
                domain: config('session.domain'),
                secure: (bool) config('session.secure', false),
                httpOnly: true,
                raw: false,
                sameSite: (string) config('session.same_site', 'lax')
            ));
        }

        return $next($request);
    }
}

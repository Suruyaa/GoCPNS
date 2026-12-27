<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $isLibraryStream = $request->routeIs('library.stream');
        $frameAncestors = $isLibraryStream ? "'self'" : "'none'";

        $viteSources = $this->viteDevSources();
        $scriptSrc = trim("'self' 'unsafe-inline' 'unsafe-eval' ".$viteSources['http']);
        $styleSrc = trim("'self' 'unsafe-inline' https://fonts.googleapis.com ".$viteSources['http']);
        $connectSrc = trim("'self' ".$viteSources['http'].' '.$viteSources['ws']);
        $fontSrc = trim("'self' https://fonts.gstatic.com data: ".$viteSources['http']);

        $csp = implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors {$frameAncestors}",
            "frame-src 'self' blob:",
            "object-src 'self' blob:",
            "media-src 'self' blob:",
            "img-src 'self' data: blob:",
            "font-src {$fontSrc}",
            "style-src {$styleSrc}",
            "script-src {$scriptSrc}",
            "connect-src {$connectSrc}",
        ]);

        $response->headers->set('X-Frame-Options', $isLibraryStream ? 'SAMEORIGIN' : 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()'
        );
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->remove('X-Powered-By');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Allow Vite dev server origins only when running locally with a hot file.
     *
     * @return array{http: string, ws: string}
     */
    private function viteDevSources(): array
    {
        if (app()->isLocal() && is_file(public_path('hot'))) {
            return [
                'http' => 'http://127.0.0.1:5173 http://localhost:5173',
                'ws' => 'ws://127.0.0.1:5173 ws://localhost:5173',
            ];
        }

        return ['http' => '', 'ws' => ''];
    }
}

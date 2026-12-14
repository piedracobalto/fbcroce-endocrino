<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Vite::useCspNonce();

        View::share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request, $nonce));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }

    /**
     * Build the Content Security Policy for the response.
     */
    protected function contentSecurityPolicy(Request $request, string $nonce): string
    {
        $scriptSources = ["'self'", "'nonce-{$nonce}'"];
        $styleSources = ["'self'", 'https://fonts.googleapis.com'];
        $connectSources = ["'self'"];

        // Vite's development server needs to be reachable while running `npm run dev`.
        if (app()->environment('local')) {
            $devHttpOrigins = [
                'http://localhost:5173',
                'http://127.0.0.1:5173',
            ];

            $devWsOrigins = [
                'ws://localhost:5173',
                'ws://127.0.0.1:5173',
            ];

            $scriptSources = [...$scriptSources, ...$devHttpOrigins];
            $styleSources = [...$styleSources, ...$devHttpOrigins, "'unsafe-inline'"];
            $connectSources = [...$connectSources, ...$devHttpOrigins, ...$devWsOrigins];
        }

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            "object-src 'none'",
            'script-src '.implode(' ', $scriptSources),
            'style-src '.implode(' ', $styleSources),
            "img-src 'self' data:",
            "font-src 'self' https://fonts.gstatic.com",
            'frame-src https://www.google.com https://maps.google.com',
            'connect-src '.implode(' ', $connectSources),
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}

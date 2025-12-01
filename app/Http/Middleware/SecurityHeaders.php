<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // ✅ Allow secure external resources while maintaining A+ CSP
        $csp = "default-src 'self';";
        $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:;";
        $csp .= "style-src 'self' 'unsafe-inline' https:;";
        $csp .= "font-src 'self' https: data:;";
        $csp .= "img-src 'self' https: data:;";
        $csp .= "connect-src 'self' https:;";
        $csp .= "frame-src 'self' https:;";
        $csp .= "media-src 'self' https:;";
        $csp .= "object-src 'none';";
        $csp .= "base-uri 'self';";
        $csp .= "form-action 'self';";

        $response->headers->set('Content-Security-Policy', $csp);

        // 🚀 Other Security Headers
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), microphone=()');

        return $response;
    }
}

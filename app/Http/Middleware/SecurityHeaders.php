<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Paksa HTTPS selama 1 tahun, termasuk subdomain
        $response->headers->set(
            'Strict-Transport-Security',
            'max-age=31536000; includeSubDomains'
        );

        // Cegah clickjacking - larang di-embed iframe situs lain
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Cegah MIME-sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Batasi info referrer yang dikirim ke situs lain
        $response->headers->set(
            'Referrer-Policy',
            'strict-origin-when-cross-origin'
        );

        // Nonaktifkan fitur browser yang tidak dipakai
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=()'
        );

        return $response;
    }
}
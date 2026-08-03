<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPerformanceCacheHeaders
{
    /**
     * Handle an incoming request and attach optimized Cache-Control and performance headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $path = $request->path();

        // For static assets (build, fonts, images, css, js)
        if (preg_match('/\.(?:woff2?|ttf|eot|png|jpe?g|webp|avif|gif|svg|ico|css|js|map)$/i', $path)) {
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('Vary', 'Accept-Encoding');
        } else {
            // For public Blade page responses
            if ($request->isMethod('GET') && !str_starts_with($path, 'admin') && !str_starts_with($path, 'lg-admin')) {
                $response->headers->set('Cache-Control', 'public, max-age=3600, s-maxage=86400, must-revalidate');
                $response->headers->set('Vary', 'Accept-Encoding, Cookie');
            }
        }

        return $response;
    }
}

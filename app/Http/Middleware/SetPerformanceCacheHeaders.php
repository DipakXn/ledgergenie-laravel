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
            // Redirect and gone responses carry their own cache policy.
            if (in_array($response->getStatusCode(), [301, 302, 307, 410, 451], true)) {
                return $response;
            }

            // Public Blade pages. Signed blog previews must not be stored by a shared cache.
            if ($request->routeIs('blog.preview')) {
                $response->headers->set('Cache-Control', 'private, no-store');
                $response->headers->set('Pragma', 'no-cache');

                return $response;
            }

            if ($request->isMethod('GET') && ! str_starts_with($path, 'admin') && ! str_starts_with($path, 'lg-admin')) {
                if ($request->user() !== null) {
                    $response->headers->set('Cache-Control', 'private, no-store');
                    $response->headers->set('Pragma', 'no-cache');
                } else {
                    $response->headers->set('Cache-Control', 'public, max-age=3600, s-maxage=86400, must-revalidate');
                }

                $response->headers->set('Vary', 'Accept-Encoding, Cookie');
            }
        }

        return $response;
    }
}

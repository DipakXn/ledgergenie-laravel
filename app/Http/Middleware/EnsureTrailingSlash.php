<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrailingSlash
{
    /**
     * Handle an incoming request.
     * Redirects non-trailing slash GET requests to trailing slash URLs for web pages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET')) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        $path = parse_url($uri, PHP_URL_PATH);

        if (
            $path !== '/' &&
            ! str_ends_with($path, '/') &&
            ! pathinfo($path, PATHINFO_EXTENSION) &&
            ! $request->is('admin*') &&
            ! $request->is('lg-admin*') &&
            ! $request->is('livewire*') &&
            ! $request->is('sitemap.xml') &&
            ! $request->is('up')
        ) {
            $query = parse_url($uri, PHP_URL_QUERY);
            $targetUrl = $path . '/' . ($query ? '?' . $query : '');

            return redirect()->to($targetUrl, 301);
        }

        return $next($request);
    }
}

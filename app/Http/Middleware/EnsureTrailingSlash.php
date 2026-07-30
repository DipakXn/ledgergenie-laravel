<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrailingSlash
{
    /**
     * Handle an incoming request.
     * Ensures web page URLs end with a trailing slash and media/asset URLs are slash-free.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET')) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/') {
            return $next($request);
        }

        $cleanPath = ltrim($path, '/');
        $pathOnly = parse_url($cleanPath, PHP_URL_PATH) ?? $cleanPath;
        $extension = pathinfo($pathOnly, PATHINFO_EXTENSION);

        // Check if request is for storage, static asset, or system route
        $isAssetOrSystemRoute = ! empty($extension) || $request->is(
            'storage*',
            'media*',
            'build*',
            'assets*',
            'admin*',
            'lg-admin*',
            'livewire*',
            'sitemap.xml',
            'robots.txt',
            'favicon.ico',
            'up'
        );

        // Case 1: Asset / Media / System request ends with a trailing slash -> Redirect (301) to clean slash-free URL
        if ($isAssetOrSystemRoute && str_ends_with($path, '/')) {
            $slashFreePath = rtrim($path, '/');
            $query = parse_url($uri, PHP_URL_QUERY);
            $targetUrl = $slashFreePath . ($query ? '?' . $query : '');

            return redirect()->to($targetUrl, 301);
        }

        // Case 2: Web page request does not end with a trailing slash -> Redirect (301) to trailing slash URL
        if (! $isAssetOrSystemRoute && ! str_ends_with($path, '/')) {
            $query = parse_url($uri, PHP_URL_QUERY);
            $targetUrl = $path . '/' . ($query ? '?' . $query : '');

            return redirect()->to($targetUrl, 301);
        }

        return $next($request);
    }
}

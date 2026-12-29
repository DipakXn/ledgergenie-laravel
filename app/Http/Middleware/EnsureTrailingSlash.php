<?php

namespace App\Http\Middleware;

use App\Services\Maintenance\PublicWebsiteMaintenanceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrailingSlash
{
    /**
     * Handle an incoming request.
     * Ensures web page URLs end with a trailing slash and media/asset URLs are slash-free.
     * Leaves admin, livewire, and system routes completely untouched.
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
        // Strip any leading 'public/' or '/public/' prefixes introduced by cPanel / web server rewrites
        $relative = preg_replace('#^public/#i', '', $cleanPath);

        if ($this->isMaintenanceBypassSecretPath($cleanPath) || $this->isMaintenanceBypassSecretPath($relative)) {
            return $next($request);
        }

        $isSitemapFile = (bool) preg_match('/^(?:page|post|custom)-sitemap\.xml$/i', $cleanPath)
            || (bool) preg_match('/^(?:page|post|custom)-sitemap\.xml$/i', $relative);

        // System & Admin routes must be completely untouched by trailing slash middleware
        if (
            $isSitemapFile ||
            $request->is(
                'admin*',
                'lg-admin*',
                'livewire*',
                'sitemap.xml',
                'robots.txt',
                'llms.txt',
                'favicon.ico',
                'up'
            ) ||
            Str::is([
                'admin*',
                'lg-admin*',
                'livewire*',
                '*admin*',
                '*lg-admin*',
                '*livewire*',
                'sitemap.xml',
                '*-sitemap.xml',
                'robots.txt',
                'llms.txt',
                'favicon.ico',
                'up',
            ], $cleanPath) ||
            Str::is([
                'admin*',
                'lg-admin*',
                'livewire*',
                'sitemap.xml',
                '*-sitemap.xml',
                'robots.txt',
                'llms.txt',
                'favicon.ico',
                'up',
            ], $relative)
        ) {
            return $next($request);
        }

        $pathOnly = parse_url($relative, PHP_URL_PATH) ?? $relative;
        $extension = pathinfo($pathOnly, PATHINFO_EXTENSION);

        // Check if request is for storage or static assets
        $isMediaOrAsset = ! empty($extension) || $request->is(
            'storage*',
            'media*',
            'build*',
            'assets*'
        ) || Str::is([
            'storage*',
            'media*',
            'build*',
            'assets*',
            '*storage*',
            '*media*',
            '*build*',
            '*assets*',
        ], $cleanPath) || Str::is([
            'storage*',
            'media*',
            'build*',
            'assets*',
        ], $relative);

        // Case 1: Asset / Media request ends with a trailing slash -> Redirect (301) to clean slash-free URL
        if ($isMediaOrAsset && str_ends_with($path, '/')) {
            $slashFreePath = rtrim($path, '/');
            $query = parse_url($uri, PHP_URL_QUERY);
            $targetUrl = $slashFreePath.($query ? '?'.$query : '');

            return redirect()->to($targetUrl, 301);
        }

        // Case 2: Public web page request does not end with a trailing slash -> Redirect (301) to trailing slash URL
        // Signed URLs are validated without a trailing slash, so they must not be rewritten.
        if (! $isMediaOrAsset && ! str_ends_with($path, '/') && ! $request->query->has('signature')) {
            $query = parse_url($uri, PHP_URL_QUERY);
            $targetUrl = $path.'/'.($query ? '?'.$query : '');

            return redirect()->to($targetUrl, 301);
        }

        return $next($request);
    }

    protected function isMaintenanceBypassSecretPath(string $path): bool
    {
        if (! app()->isDownForMaintenance()) {
            return false;
        }

        $secret = PublicWebsiteMaintenanceService::maintenanceSecret();

        if ($secret === null || $secret === '') {
            return false;
        }

        return $path === $secret;
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\PageVisit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Perform actions after the response has been sent to the browser.
     * This ensures visitor logging never slows down user page loading.
     */
    public function terminate(Request $request, Response $response): void
    {
        // Only track successful GET requests for non-admin, non-asset routes
        if (!$request->isMethod('GET') || $response->getStatusCode() >= 400) {
            return;
        }

        $path = trim($request->path(), '/');
        if ($path === '') {
            $path = '/';
        }

        // Ignore admin panel, livewire requests, backend assets, and static files
        if (
            Str::startsWith($path, ['lg-admin', 'livewire', 'filament', 'api', '_debugbar', 'storage']) ||
            Str::contains($path, ['.css', '.js', '.png', '.jpg', '.jpeg', '.svg', '.ico', '.woff', '.ttf', '.map'])
        ) {
            return;
        }

        $ip = $request->ip() ?? '127.0.0.1';

        // Deduplicate reloads within a 15-minute window for same IP & page
        $cacheKey = 'visitor_track:' . md5($ip . '|' . $path);
        if (Cache::has($cacheKey)) {
            return;
        }

        Cache::put($cacheKey, true, now()->addMinutes(15));

        // Resolve country header if provided by CDN / proxy (e.g. Cloudflare)
        $country = $request->header('CF-IPCountry')
            ?? $request->header('X-Country')
            ?? null;

        $user_agent = Str::limit($request->userAgent() ?? '', 500);
        $referrer = Str::limit($request->header('referer') ?? '', 500);

        try {
            PageVisit::create([
                'visited_page' => $path,
                'ip_address'   => $ip,
                'country'      => $country,
                'user_agent'   => $user_agent,
                'referrer'     => $referrer,
            ]);
        } catch (\Throwable $e) {
            // Silently swallow errors to avoid any logger interruption
        }
    }
}

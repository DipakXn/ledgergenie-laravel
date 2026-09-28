<?php

namespace App\Providers;

use App\Services\TrailingSlashUrlGenerator;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('url', function ($app) {
            $routes = $app['router']->getRoutes();

            $app->instance('routes', $routes);

            return new TrailingSlashUrlGenerator(
                $routes,
                $app->rebinding('request', function ($app, $request) {
                    $app['url']->setRequest($request);
                }),
                $app['config']['app.asset_url']
            );
        });
    }

    /**
     * Bootstrap any application services.
     *
     * Sets the PHP runtime timezone to match the application timezone (IST by default),
     * ensuring all PHP date/time functions, Carbon instances, logs, queued jobs,
     * and scheduled tasks consistently use the configured timezone.
     */
    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone'));

        // CSS stays preloaded. JS chunks are discovered from the module graph so they
        // do not compete with the stylesheet, font, and hero image.
        Vite::usePreloadTagAttributes(function (string $src, string $url) {
            $path = parse_url($url, PHP_URL_PATH) ?: $src;

            if (str_ends_with($path, '.js')) {
                return false;
            }

            return [];
        });
    }
}

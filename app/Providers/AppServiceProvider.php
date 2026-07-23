<?php

namespace App\Providers;

use App\Services\TrailingSlashUrlGenerator;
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
    }
}

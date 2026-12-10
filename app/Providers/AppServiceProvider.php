<?php

namespace App\Providers;

use App\Http\View\Composers\FrontendAdminToolbarComposer;
use App\Listeners\Queue\LogQueueBusy;
use App\Listeners\Queue\UpdateQueueWorkerHeartbeat;
use App\Models\User;
use App\Modules\Media\Observers\SyncMediaAssetObserver;
use App\Policies\UserPolicy;
use App\Services\TrailingSlashUrlGenerator;
use App\Support\Maintenance\MaintenanceBypass;
use Illuminate\Auth\Events\Login;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\QueueBusy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $publicPath = config('app.public_path');

        if (is_string($publicPath) && $publicPath !== '') {
            $resolved = realpath($publicPath) ?: $publicPath;
            $this->app->usePublicPath($resolved);
        }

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
        Gate::policy(User::class, UserPolicy::class);

        View::composer('layouts.app', FrontendAdminToolbarComposer::class);

        date_default_timezone_set(config('app.timezone'));

        $publicPath = config('app.public_path');

        if (is_string($publicPath) && $publicPath !== '' && ! is_dir($publicPath)) {
            Log::warning("PUBLIC_PATH is set but is not a directory: {$publicPath}");
        }

        Media::observe(SyncMediaAssetObserver::class);

        // Keep heavy JS chunks off the preload scanner. Alpine is the one exception:
        // the entry module imports it, so preloading it removes a network round trip.
        Vite::usePreloadTagAttributes(function (string $src, string $url) {
            $path = parse_url($url, PHP_URL_PATH) ?: $src;

            if (str_ends_with(strtolower($path), '.js') && ! str_contains(strtolower($path), 'alpine')) {
                return false;
            }

            return [];
        });

        Event::listen(Login::class, function (Login $event): void {
            MaintenanceBypass::queueCookieIfEligible($event->user instanceof User ? $event->user : null);
        });

        Event::listen(QueueBusy::class, LogQueueBusy::class);
        Event::listen(JobProcessed::class, UpdateQueueWorkerHeartbeat::class);
        Event::listen(JobFailed::class, UpdateQueueWorkerHeartbeat::class);
    }
}

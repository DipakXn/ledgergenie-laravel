<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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

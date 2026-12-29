<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Filament\Pages\ManageMaintenanceMode;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Foundation\Application;

class EnvironmentChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $laravel = Application::VERSION;
        $php = PHP_VERSION;
        $env = (string) config('app.env');
        $debug = (bool) config('app.debug');

        $message = "Laravel {$laravel}, PHP {$php}, {$env} environment.";

        if ($env === 'production' && $debug) {
            return new WebsiteHealthCheckResult(
                key: 'environment',
                label: 'Environment',
                status: WebsiteHealthStatus::Warning,
                message: $message.' APP_DEBUG is enabled in production.',
                linkPage: ManageMaintenanceMode::class,
                linkLabel: 'Maintenance Mode',
            );
        }

        return new WebsiteHealthCheckResult(
            key: 'environment',
            label: 'Environment',
            status: WebsiteHealthStatus::Healthy,
            message: $message,
            linkPage: ManageMaintenanceMode::class,
            linkLabel: 'Maintenance Mode',
        );
    }
}
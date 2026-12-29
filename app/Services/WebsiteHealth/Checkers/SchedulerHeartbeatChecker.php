<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SchedulerHeartbeatChecker
{
    public const CACHE_KEY = 'website_health.scheduler_heartbeat';

    public function check(): WebsiteHealthCheckResult
    {
        $maxAge = (int) config('website-health.scheduler_max_age_seconds', 120);
        $heartbeat = Cache::get(self::CACHE_KEY);

        if ($heartbeat === null) {
            return new WebsiteHealthCheckResult(
                key: 'scheduler',
                label: 'Scheduler',
                status: WebsiteHealthStatus::Unhealthy,
                message: 'No scheduler signal has been recorded. Ensure server cron runs `php artisan schedule:run` every minute.',
            );
        }

        $last = Carbon::parse($heartbeat);
        $ageSeconds = (int) $last->diffInSeconds(now());

        if ($ageSeconds > $maxAge) {
            return new WebsiteHealthCheckResult(
                key: 'scheduler',
                label: 'Scheduler',
                status: WebsiteHealthStatus::Unhealthy,
                message: "The scheduler signal is stale (last seen {$ageSeconds} seconds ago). Expected within {$maxAge} seconds.",
            );
        }

        return new WebsiteHealthCheckResult(
            key: 'scheduler',
            label: 'Scheduler',
            status: WebsiteHealthStatus::Healthy,
            message: 'The scheduler signal is current.',
        );
    }
}
<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Filament\Pages\QueueMonitor;
use App\Services\Queue\DatabaseQueueMonitorService;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class QueueHealthChecker
{
    public const WORKER_HEARTBEAT_CACHE_KEY = 'website_health.queue_worker_heartbeat';

    public function __construct(
        protected DatabaseQueueMonitorService $queueMonitor,
    ) {}

    public function check(): WebsiteHealthCheckResult
    {
        $snapshot = $this->queueMonitor->snapshot();
        $totals = $snapshot['totals'] ?? [];
        $health = $snapshot['health'] ?? [];
        $pending = (int) ($totals['pending'] ?? 0);
        $reserved = (int) ($totals['reserved'] ?? 0);
        $failed24h = (int) ($totals['failed_last_24h'] ?? 0);
        $driverSupported = (bool) ($snapshot['driver_supported'] ?? false);

        $message = sprintf(
            'Pending %d, reserved %d, failed in the last 24 hours %d.',
            $pending,
            $reserved,
            $failed24h,
        );

        if (! $driverSupported) {
            return new WebsiteHealthCheckResult(
                key: 'queue',
                label: 'Queue',
                status: WebsiteHealthStatus::Warning,
                message: $message.' Queue driver is not database-backed; worker monitoring is limited.',
                linkPage: QueueMonitor::class,
                linkLabel: 'Queue monitor',
            );
        }

        $isBusy = ! (bool) ($health['is_healthy'] ?? true);
        $workerStatus = $this->evaluateWorkerHeartbeat($pending);

        if ($isBusy) {
            return new WebsiteHealthCheckResult(
                key: 'queue',
                label: 'Queue',
                status: WebsiteHealthStatus::Warning,
                message: $message.' The monitored queue exceeds the busy threshold.',
                linkPage: QueueMonitor::class,
                linkLabel: 'Queue monitor',
            );
        }

        if ($workerStatus === WebsiteHealthStatus::Warning) {
            return new WebsiteHealthCheckResult(
                key: 'queue',
                label: 'Queue',
                status: WebsiteHealthStatus::Warning,
                message: $message.' The queue worker signal is stale while jobs are waiting.',
                linkPage: QueueMonitor::class,
                linkLabel: 'Queue monitor',
            );
        }

        $workerNote = $workerStatus === WebsiteHealthStatus::Healthy
            ? ' The queue worker signal is current.'
            : '';

        return new WebsiteHealthCheckResult(
            key: 'queue',
            label: 'Queue',
            status: WebsiteHealthStatus::Healthy,
            message: $message.$workerNote,
            linkPage: QueueMonitor::class,
            linkLabel: 'Queue monitor',
        );
    }

    protected function evaluateWorkerHeartbeat(int $pendingJobs): WebsiteHealthStatus
    {
        if ($pendingJobs === 0) {
            return WebsiteHealthStatus::Healthy;
        }

        $maxAge = (int) config('website-health.queue_worker_max_age_seconds', 300);
        $heartbeat = Cache::get(self::WORKER_HEARTBEAT_CACHE_KEY);

        if ($heartbeat === null) {
            return WebsiteHealthStatus::Warning;
        }

        $ageSeconds = (int) Carbon::parse($heartbeat)->diffInSeconds(now());

        return $ageSeconds > $maxAge
            ? WebsiteHealthStatus::Warning
            : WebsiteHealthStatus::Healthy;
    }
}
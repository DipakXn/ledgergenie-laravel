<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Filament\Pages\LogViewer;
use App\Services\LogParserService;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Support\Carbon;

class RecentErrorsChecker
{
    public function __construct(
        protected LogParserService $logParser,
    ) {}

    public function check(): WebsiteHealthCheckResult
    {
        $logPath = storage_path('logs/laravel.log');
        $maxEntries = (int) config('website-health.log_scan_max_entries', 500);
        $windowHours = (int) config('website-health.recent_errors_window_hours', 1);
        $cutoff = now()->subHours($windowHours);

        $entries = $this->logParser->getLogs($logPath, $maxEntries);
        $errorLevels = ['ERROR', 'CRITICAL', 'EMERGENCY', 'ALERT'];
        $count = 0;

        foreach ($entries as $entry) {
            $level = strtoupper((string) ($entry['level'] ?? ''));

            if (! in_array($level, $errorLevels, true)) {
                continue;
            }

            try {
                $loggedAt = Carbon::parse($entry['datetime']);
            } catch (\Throwable) {
                continue;
            }

            if ($loggedAt->greaterThanOrEqualTo($cutoff)) {
                $count++;
            }
        }

        if ($count === 0) {
            return new WebsiteHealthCheckResult(
                key: 'recent_errors',
                label: 'Recent errors',
                status: WebsiteHealthStatus::Healthy,
                message: "No application errors in the last {$windowHours} hour(s).",
                linkPage: LogViewer::class,
                linkLabel: 'Application logs',
            );
        }

        return new WebsiteHealthCheckResult(
            key: 'recent_errors',
            label: 'Recent errors',
            status: WebsiteHealthStatus::Warning,
            message: "{$count} application error(s) in the last {$windowHours} hour(s).",
            linkPage: LogViewer::class,
            linkLabel: 'Application logs',
        );
    }
}
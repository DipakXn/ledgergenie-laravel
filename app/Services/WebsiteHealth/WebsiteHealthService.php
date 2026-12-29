<?php

namespace App\Services\WebsiteHealth;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\Checkers\DatabaseChecker;
use App\Services\WebsiteHealth\Checkers\DiskSpaceChecker;
use App\Services\WebsiteHealth\Checkers\EnvironmentChecker;
use App\Services\WebsiteHealth\Checkers\QueueHealthChecker;
use App\Services\WebsiteHealth\Checkers\RecentErrorsChecker;
use App\Services\WebsiteHealth\Checkers\SchedulerHeartbeatChecker;
use App\Services\WebsiteHealth\Checkers\SslCertificateChecker;
use App\Services\WebsiteHealth\Checkers\StorageChecker;
use App\Services\WebsiteHealth\Checkers\WebsiteHttpChecker;

class WebsiteHealthService
{
    public function __construct(
        protected WebsiteHttpChecker $websiteHttpChecker,
        protected DatabaseChecker $databaseChecker,
        protected StorageChecker $storageChecker,
        protected DiskSpaceChecker $diskSpaceChecker,
        protected SchedulerHeartbeatChecker $schedulerHeartbeatChecker,
        protected QueueHealthChecker $queueHealthChecker,
        protected SslCertificateChecker $sslCertificateChecker,
        protected EnvironmentChecker $environmentChecker,
        protected RecentErrorsChecker $recentErrorsChecker,
    ) {}

    /**
     * @return array{overall_status: WebsiteHealthStatus, checks: list<WebsiteHealthCheckResult>, summary: ?string}
     */
    public function run(): array
    {
        $enabled = (array) config('website-health.enabled_checks', []);
        $results = [];

        $map = [
            'website' => fn () => $this->websiteHttpChecker->check(),
            'database' => fn () => $this->databaseChecker->check(),
            'storage' => fn () => $this->storageChecker->check(),
            'disk_space' => fn () => $this->diskSpaceChecker->check(),
            'scheduler' => fn () => $this->schedulerHeartbeatChecker->check(),
            'queue' => fn () => $this->queueHealthChecker->check(),
            'ssl_certificate' => fn () => $this->sslCertificateChecker->check(),
            'environment' => fn () => $this->environmentChecker->check(),
            'recent_errors' => fn () => $this->recentErrorsChecker->check(),
        ];

        foreach ($map as $key => $runner) {
            if (array_key_exists($key, $enabled) && $enabled[$key] === false) {
                $results[] = new WebsiteHealthCheckResult(
                    key: $key,
                    label: ucfirst(str_replace('_', ' ', $key)),
                    status: WebsiteHealthStatus::Skipped,
                    message: 'This check is disabled in configuration.',
                );

                continue;
            }

            $results[] = $runner();
        }

        $overall = $this->aggregateOverallStatus($results);
        $summary = $this->buildSummary($results);

        return [
            'overall_status' => $overall,
            'checks' => $results,
            'summary' => $summary,
        ];
    }

    /**
     * @param  list<WebsiteHealthCheckResult>  $results
     */
    public function aggregateOverallStatus(array $results): WebsiteHealthStatus
    {
        $worst = WebsiteHealthStatus::Healthy;

        foreach ($results as $result) {
            if ($result->status->isWorseThan($worst)) {
                $worst = $result->status;
            }
        }

        if ($worst === WebsiteHealthStatus::Unhealthy) {
            return WebsiteHealthStatus::Unhealthy;
        }

        if ($worst === WebsiteHealthStatus::Warning || $worst === WebsiteHealthStatus::Skipped) {
            return WebsiteHealthStatus::Warning;
        }

        return WebsiteHealthStatus::Healthy;
    }

    /**
     * @param  list<WebsiteHealthCheckResult>  $results
     */
    protected function buildSummary(array $results): ?string
    {
        $parts = [];

        foreach ($results as $result) {
            if (in_array($result->status, [WebsiteHealthStatus::Warning, WebsiteHealthStatus::Unhealthy], true)) {
                $parts[] = $result->label.': '.$result->message;
            }
        }

        if ($parts === []) {
            return 'None';
        }

        $summary = implode(' ', $parts);

        return mb_strlen($summary) > 497 ? mb_substr($summary, 0, 497).'...' : $summary;
    }
}
<?php

namespace Tests\Unit;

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
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use App\Services\WebsiteHealth\WebsiteHealthService;
use PHPUnit\Framework\TestCase;

class WebsiteHealthServiceTest extends TestCase
{
    public function test_aggregate_marks_unhealthy_when_any_check_fails(): void
    {
        $service = $this->serviceInstance();

        $results = [
            new WebsiteHealthCheckResult('a', 'A', WebsiteHealthStatus::Healthy, 'ok'),
            new WebsiteHealthCheckResult('b', 'B', WebsiteHealthStatus::Unhealthy, 'fail'),
        ];

        $this->assertSame(WebsiteHealthStatus::Unhealthy, $service->aggregateOverallStatus($results));
    }

    public function test_aggregate_warning_when_only_warnings_or_skipped(): void
    {
        $service = $this->serviceInstance();

        $results = [
            new WebsiteHealthCheckResult('a', 'A', WebsiteHealthStatus::Healthy, 'ok'),
            new WebsiteHealthCheckResult('b', 'B', WebsiteHealthStatus::Skipped, 'skip'),
        ];

        $this->assertSame(WebsiteHealthStatus::Warning, $service->aggregateOverallStatus($results));
    }

    private function serviceInstance(): WebsiteHealthService
    {
        return new WebsiteHealthService(
            $this->createMock(WebsiteHttpChecker::class),
            $this->createMock(DatabaseChecker::class),
            $this->createMock(StorageChecker::class),
            $this->createMock(DiskSpaceChecker::class),
            $this->createMock(SchedulerHeartbeatChecker::class),
            $this->createMock(QueueHealthChecker::class),
            $this->createMock(SslCertificateChecker::class),
            $this->createMock(EnvironmentChecker::class),
            $this->createMock(RecentErrorsChecker::class),
        );
    }
}
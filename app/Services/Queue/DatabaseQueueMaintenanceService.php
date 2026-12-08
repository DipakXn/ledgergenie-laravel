<?php

namespace App\Services\Queue;

use App\Models\MaintenanceActionLog;
use App\Models\User;
use App\Services\Maintenance\MaintenanceAuditLogger;
use App\Support\Queue\QueueMonitorConfig;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

class DatabaseQueueMaintenanceService
{
    public function __construct(
        protected MaintenanceAuditLogger $audit,
    ) {}

    public function assertDatabaseDriver(): void
    {
        if ((string) config('queue.default') !== 'database') {
            throw new RuntimeException('Queue maintenance is only available when QUEUE_CONNECTION=database.');
        }
    }

    public function retryFailed(string $uuid, User $user): void
    {
        $this->assertDatabaseDriver();
        Artisan::call('queue:retry', ['id' => $uuid]);
        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_RETRY_FAILED, $user);
    }

    public function forgetFailed(string $uuid, User $user): void
    {
        $this->assertDatabaseDriver();
        Artisan::call('queue:forget', ['id' => $uuid]);
        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_FORGET_FAILED, $user);
    }

    public function retryAllFailed(User $user): void
    {
        $this->assertDatabaseDriver();
        Artisan::call('queue:retry', ['id' => 'all']);
        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_RETRY_ALL_FAILED, $user);
    }

    public function flushFailed(User $user): void
    {
        $this->assertDatabaseDriver();
        Artisan::call('queue:flush');
        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_FLUSH_FAILED, $user);
    }

    public function clearPending(string $queue, User $user): void
    {
        $this->assertDatabaseDriver();

        $monitored = QueueMonitorConfig::monitoredQueue();
        $connection = $monitored['connection'] ?? 'database';

        Artisan::call('queue:clear', [
            'connection' => $connection,
            '--queue' => $queue,
        ]);

        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_CLEAR_PENDING, $user);
    }

    public function restartWorkers(User $user): void
    {
        $this->assertDatabaseDriver();
        Artisan::call('queue:restart');
        $this->audit->log(MaintenanceActionLog::ACTION_QUEUE_RESTART_WORKERS, $user);
    }
}
<?php

namespace App\Services\Queue;

use App\Support\Queue\QueueMonitorConfig;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseQueueMonitorService
{
    /**
     * @return array<string, mixed>
     */
    public function snapshot(): array
    {
        $now = now()->timestamp;
        $driver = (string) config('queue.default');
        $driverSupported = $driver === 'database';
        $monitored = QueueMonitorConfig::monitoredQueue();
        $threshold = (int) config('queue.monitor.max', 100);

        $jobsTableReady = Schema::hasTable('jobs');
        $failedTableReady = Schema::hasTable('failed_jobs');

        $global = $driverSupported && $jobsTableReady
            ? $this->globalJobMetrics($now)
            : $this->emptyGlobalMetrics();

        $monitoredReady = 0;

        if ($driverSupported && $jobsTableReady && $monitored !== null) {
            $monitoredReady = $this->readyCountForQueue($monitored['queue'], $now);
        }

        $queues = [];

        foreach (QueueMonitorConfig::displayQueues() as $definition) {
            $queues[] = $driverSupported && $jobsTableReady
                ? $this->queueRow($definition, $now)
                : $this->emptyQueueRow($definition);
        }

        $failedTotal = $failedTableReady ? (int) DB::table('failed_jobs')->count() : 0;
        $failedRecent24h = $failedTableReady
            ? (int) DB::table('failed_jobs')->where('failed_at', '>=', now()->subDay())->count()
            : 0;

        $lastBusyAt = Cache::get('queue_monitor.last_busy_at');

        return [
            'refreshed_at' => now()->toIso8601String(),
            'driver' => $driver,
            'driver_supported' => $driverSupported,
            'health' => [
                'is_healthy' => $driverSupported && $monitoredReady < $threshold,
                'monitored_ready' => $monitoredReady,
                'threshold' => $threshold,
                'last_busy_at' => $lastBusyAt !== null
                    ? Carbon::parse($lastBusyAt)->toIso8601String()
                    : null,
            ],
            'totals' => [
                'total_queued' => $global['total'],
                'pending' => $global['pending'],
                'reserved' => $global['reserved'],
                'delayed' => $global['delayed'],
                'failed' => $failedTotal,
                'failed_last_24h' => $failedRecent24h,
            ],
            'queues' => $queues,
            'config' => [
                'connection' => $monitored['connection'] ?? $driver,
                'monitored_queue' => $monitored['queue'] ?? 'default',
                'media_queue' => QueueMonitorConfig::mediaQueueName(),
                'media_shares_default' => QueueMonitorConfig::mediaSharesDefaultQueue(),
                'busy_threshold' => $threshold,
            ],
            'failed_recent' => $failedTableReady ? $this->recentFailedJobs(25) : [],
        ];
    }

    /**
     * @return array{total: int, pending: int, reserved: int, delayed: int}
     */
    protected function globalJobMetrics(int $now): array
    {
        $base = DB::table('jobs');

        return [
            'total' => (int) (clone $base)->count(),
            'pending' => (int) (clone $base)
                ->whereNull('reserved_at')
                ->where('available_at', '<=', $now)
                ->count(),
            'reserved' => (int) (clone $base)->whereNotNull('reserved_at')->count(),
            'delayed' => (int) (clone $base)
                ->whereNull('reserved_at')
                ->where('available_at', '>', $now)
                ->count(),
        ];
    }

    /**
     * @return array{total: int, pending: int, reserved: int, delayed: int}
     */
    protected function emptyGlobalMetrics(): array
    {
        return [
            'total' => 0,
            'pending' => 0,
            'reserved' => 0,
            'delayed' => 0,
        ];
    }

    protected function readyCountForQueue(string $queue, int $now): int
    {
        return (int) DB::table('jobs')
            ->where('queue', $queue)
            ->whereNull('reserved_at')
            ->where('available_at', '<=', $now)
            ->count();
    }

    /**
     * @param  array{name: string, label: string, monitored: bool}  $definition
     * @return array<string, mixed>
     */
    protected function queueRow(array $definition, int $now): array
    {
        $queue = $definition['name'];
        $base = DB::table('jobs')->where('queue', $queue);

        $oldestPendingAt = (clone $base)
            ->whereNull('reserved_at')
            ->where('available_at', '<=', $now)
            ->min('available_at');

        $oldestLabel = 'N/A';

        if ($oldestPendingAt !== null) {
            $oldestLabel = Carbon::createFromTimestamp((int) $oldestPendingAt)->diffForHumans();
        }

        return [
            'name' => $queue,
            'label' => $definition['label'],
            'monitored' => $definition['monitored'],
            'total' => (int) (clone $base)->count(),
            'pending' => (int) (clone $base)
                ->whereNull('reserved_at')
                ->where('available_at', '<=', $now)
                ->count(),
            'delayed' => (int) (clone $base)
                ->whereNull('reserved_at')
                ->where('available_at', '>', $now)
                ->count(),
            'reserved' => (int) (clone $base)->whereNotNull('reserved_at')->count(),
            'oldest_pending' => $oldestLabel,
        ];
    }

    /**
     * @param  array{name: string, label: string, monitored: bool}  $definition
     * @return array<string, mixed>
     */
    protected function emptyQueueRow(array $definition): array
    {
        return [
            'name' => $definition['name'],
            'label' => $definition['label'],
            'monitored' => $definition['monitored'],
            'total' => 0,
            'pending' => 0,
            'delayed' => 0,
            'reserved' => 0,
            'oldest_pending' => 'N/A',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function recentFailedJobs(int $limit): array
    {
        return DB::table('failed_jobs')
            ->orderByDesc('failed_at')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $parsed = $this->parsePayload((string) $row->payload);
                $exception = (string) $row->exception;
                $firstLine = strtok($exception, "\n") ?: $exception;

                return [
                    'uuid' => (string) $row->uuid,
                    'job' => $parsed['display_name'].' ('.(string) $row->connection.')',
                    'queue' => (string) $row->queue,
                    'exception_preview' => mb_strlen($firstLine) > 160 ? mb_substr($firstLine, 0, 160).'…' : $firstLine,
                    'exception' => $exception,
                    'failed_human' => Carbon::parse($row->failed_at)->diffForHumans(),
                ];
            })
            ->all();
    }

    /**
     * @return array{display_name: string}
     */
    protected function parsePayload(string $payload): array
    {
        $decoded = json_decode($payload, true);

        if (! is_array($decoded)) {
            return ['display_name' => 'Unknown job'];
        }

        if (filled($decoded['displayName'] ?? null)) {
            return ['display_name' => (string) $decoded['displayName']];
        }

        if (isset($decoded['data']['commandName'])) {
            return ['display_name' => (string) $decoded['data']['commandName']];
        }

        return ['display_name' => 'Unknown job'];
    }
}
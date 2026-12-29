<?php

namespace App\Support\Queue;

final class QueueMonitorConfig
{
    /**
     * @return array{connection: string, queue: string}|null
     */
    public static function monitoredQueue(): ?array
    {
        $spec = trim((string) config('queue.monitor.queues', 'database:default'));

        if ($spec === '') {
            return null;
        }

        $parts = explode(':', $spec, 2);

        if (count($parts) !== 2) {
            return null;
        }

        return [
            'connection' => $parts[0],
            'queue' => $parts[1],
        ];
    }

    public static function mediaQueueName(): string
    {
        $configured = (string) config('media-library.queue_name', '');

        if ($configured !== '') {
            return $configured;
        }

        return (string) config('queue.monitor.media_queue_name', 'media');
    }

    public static function mediaSharesDefaultQueue(): bool
    {
        return (string) config('media-library.queue_name', '') === '';
    }

    /**
     * @return list<array{name: string, label: string, monitored: bool}>
     */
    public static function displayQueues(): array
    {
        $monitored = static::monitoredQueue();
        $monitoredName = $monitored['queue'] ?? 'default';

        $rows = [
            [
                'name' => $monitoredName,
                'label' => 'Monitored',
                'monitored' => true,
            ],
        ];

        $mediaName = static::mediaQueueName();

        if ($mediaName !== $monitoredName) {
            $rows[] = [
                'name' => $mediaName,
                'label' => 'Media conversions',
                'monitored' => false,
            ];
        }

        return $rows;
    }
}
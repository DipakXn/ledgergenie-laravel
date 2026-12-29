<?php

namespace App\Listeners\Queue;

use App\Mail\QueueBusyAlertMail;
use Illuminate\Queue\Events\QueueBusy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LogQueueBusy
{
    public function handle(QueueBusy $event): void
    {
        if (! (bool) config('queue.monitor.alert.enabled', true)) {
            return;
        }

        $threshold = (int) config('queue.monitor.max', 100);

        Log::warning('Queue busy threshold exceeded.', [
            'connection' => $event->connection,
            'queue' => $event->queue,
            'size' => $event->size,
            'threshold' => $threshold,
        ]);

        Cache::put('queue_monitor.last_busy_at', now(), now()->addDays(7));

        if (! (bool) config('queue.monitor.alert.mail_enabled', false)) {
            return;
        }

        $to = config('queue.monitor.alert.mail_to') ?: config('mail.admin_address');

        if (! filled($to)) {
            return;
        }

        $throttleMinutes = max(1, (int) config('queue.monitor.alert.throttle_minutes', 60));
        $cacheKey = sprintf(
            'queue_monitor.alert_sent:%s:%s',
            $event->connection,
            $event->queue
        );

        if (! Cache::add($cacheKey, true, now()->addMinutes($throttleMinutes))) {
            return;
        }

        Mail::to($to)->send(new QueueBusyAlertMail(
            (string) $event->connection,
            (string) $event->queue,
            (int) $event->size,
            $threshold,
        ));
    }
}
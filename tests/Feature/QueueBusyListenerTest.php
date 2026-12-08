<?php

namespace Tests\Feature;

use App\Mail\QueueBusyAlertMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Queue\Events\QueueBusy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class QueueBusyListenerTest extends TestCase
{
    use RefreshDatabase;

    public function test_queue_busy_listener_logs_and_sends_throttled_mail(): void
    {
        Mail::fake();
        Cache::flush();

        config([
            'queue.monitor.alert.enabled' => true,
            'queue.monitor.alert.mail_enabled' => true,
            'queue.monitor.alert.mail_to' => 'ops@example.com',
            'queue.monitor.alert.throttle_minutes' => 60,
            'queue.monitor.max' => 100,
        ]);

        Event::dispatch(new QueueBusy('database', 'default', 150));
        Event::dispatch(new QueueBusy('database', 'default', 160));

        Mail::assertSent(QueueBusyAlertMail::class, 1);
        Mail::assertSent(QueueBusyAlertMail::class, function (QueueBusyAlertMail $mail): bool {
            return $mail->queueName === 'default'
                && $mail->size === 150
                && $mail->threshold === 100;
        });

        $this->assertNotNull(Cache::get('queue_monitor.last_busy_at'));
    }
}
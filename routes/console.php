<?php

use App\Services\WebsiteHealth\Checkers\SchedulerHeartbeatChecker;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$monitorMax = (int) config('queue.monitor.max', 100);
$monitorQueues = (string) config('queue.monitor.queues', 'database:default');

Schedule::command("queue:monitor {$monitorQueues} --max={$monitorMax}")
    ->everyMinute()
    ->withoutOverlapping();

Schedule::call(function (): void {
    Cache::put(
        SchedulerHeartbeatChecker::CACHE_KEY,
        now()->toIso8601String(),
        now()->addMinutes(5),
    );
})->name('website-health-scheduler-heartbeat')->everyMinute()->withoutOverlapping();

Schedule::command('website-health:run --trigger=scheduled')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::command('website-health:prune')
    ->daily()
    ->withoutOverlapping();

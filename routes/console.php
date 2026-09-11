<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$monitorMax = (int) config('queue.monitor.max', 100);
$monitorQueues = (string) config('queue.monitor.queues', 'database:default');

Schedule::command("queue:monitor {$monitorQueues} --max={$monitorMax}")
    ->everyMinute()
    ->withoutOverlapping();

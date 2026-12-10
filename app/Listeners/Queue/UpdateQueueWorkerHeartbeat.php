<?php

namespace App\Listeners\Queue;

use App\Services\WebsiteHealth\Checkers\QueueHealthChecker;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Support\Facades\Cache;

class UpdateQueueWorkerHeartbeat
{
    public function handle(JobProcessed|JobFailed $event): void
    {
        Cache::put(
            QueueHealthChecker::WORKER_HEARTBEAT_CACHE_KEY,
            now()->toIso8601String(),
            now()->addDay(),
        );
    }
}
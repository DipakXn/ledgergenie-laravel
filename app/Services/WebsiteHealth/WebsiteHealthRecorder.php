<?php

namespace App\Services\WebsiteHealth;

use App\Enums\WebsiteHealthTrigger;
use App\Models\WebsiteHealthCheck;

class WebsiteHealthRecorder
{
    /**
     * @param  array{overall_status: \App\Enums\WebsiteHealthStatus, checks: list<WebsiteHealthCheckResult>, summary: ?string}  $payload
     */
    public function record(array $payload, WebsiteHealthTrigger $trigger): WebsiteHealthCheck
    {
        $checks = array_map(
            fn (WebsiteHealthCheckResult $result) => $result->toArray(),
            $payload['checks'],
        );

        return WebsiteHealthCheck::query()->create([
            'checked_at' => now(),
            'trigger' => $trigger,
            'overall_status' => $payload['overall_status'],
            'checks' => $checks,
            'summary' => $payload['summary'],
        ]);
    }

    public function pruneHistory(): int
    {
        $days = (int) config('website-health.history_retention_days', 30);
        $cutoff = now()->subDays($days);

        return WebsiteHealthCheck::query()
            ->where('checked_at', '<', $cutoff)
            ->delete();
    }
}
<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Support\Facades\DB;
use Throwable;

class DatabaseChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver", 'mysql');
        $database = (string) config("database.connections.{$connection}.database", '');

        $started = hrtime(true);

        try {
            DB::connection()->getPdo();
            DB::select('select 1 as health');
            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);

            $name = $database !== '' ? $database : $connection;

            return new WebsiteHealthCheckResult(
                key: 'database',
                label: 'Database',
                status: WebsiteHealthStatus::Healthy,
                message: "The {$driver} database {$name} responded. Response time {$elapsedMs} ms.",
                responseTimeMs: $elapsedMs,
            );
        } catch (Throwable $exception) {
            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);

            return new WebsiteHealthCheckResult(
                key: 'database',
                label: 'Database',
                status: WebsiteHealthStatus::Unhealthy,
                message: 'Database connection failed: '.$exception->getMessage().'. Response time '.$elapsedMs.' ms.',
                responseTimeMs: $elapsedMs,
            );
        }
    }
}
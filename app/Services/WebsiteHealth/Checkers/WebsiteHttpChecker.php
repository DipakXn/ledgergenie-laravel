<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Filament\Pages\ManageMaintenanceMode;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Illuminate\Support\Facades\Http;
use Throwable;

class WebsiteHttpChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $url = $this->resolveCheckUrl();
        $timeout = (int) config('website-health.http_timeout', 15);
        $started = hrtime(true);

        try {
            $response = Http::timeout($timeout)
                ->withOptions(['allow_redirects' => true])
                ->get($url);

            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);
            $status = $response->status();

            if ($status >= 200 && $status < 400) {
                return new WebsiteHealthCheckResult(
                    key: 'website',
                    label: 'Website',
                    status: WebsiteHealthStatus::Healthy,
                    message: "The website responded with HTTP {$status}. Response time {$elapsedMs} ms.",
                    responseTimeMs: $elapsedMs,
                );
            }

            if ($status === 503) {
                return new WebsiteHealthCheckResult(
                    key: 'website',
                    label: 'Website',
                    status: WebsiteHealthStatus::Warning,
                    message: 'The website responded with HTTP 503. Public maintenance mode may be active. Response time '.$elapsedMs.' ms.',
                    responseTimeMs: $elapsedMs,
                    linkPage: ManageMaintenanceMode::class,
                    linkLabel: 'Maintenance Mode',
                );
            }

            return new WebsiteHealthCheckResult(
                key: 'website',
                label: 'Website',
                status: WebsiteHealthStatus::Unhealthy,
                message: "The website responded with HTTP {$status}. Response time {$elapsedMs} ms.",
                responseTimeMs: $elapsedMs,
            );
        } catch (Throwable $exception) {
            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);

            return new WebsiteHealthCheckResult(
                key: 'website',
                label: 'Website',
                status: WebsiteHealthStatus::Unhealthy,
                message: 'Could not reach the website: '.$exception->getMessage().'. Response time '.$elapsedMs.' ms.',
                responseTimeMs: $elapsedMs,
            );
        }
    }

    protected function resolveCheckUrl(): string
    {
        $url = rtrim((string) config('website-health.url'), '/');
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '';

        if ($path === '' || $path === '/') {
            return $url.'/';
        }

        if (! str_ends_with($url, '/')) {
            return $url.'/';
        }

        return $url;
    }
}
<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use Throwable;

class SslCertificateChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $url = (string) config('website-health.url');
        $host = parse_url($url, PHP_URL_HOST);
        $scheme = parse_url($url, PHP_URL_SCHEME) ?? 'https';

        if (! is_string($host) || $host === '') {
            return new WebsiteHealthCheckResult(
                key: 'ssl_certificate',
                label: 'SSL certificate',
                status: WebsiteHealthStatus::Skipped,
                message: 'Could not determine host for SSL check.',
            );
        }

        if ($this->isLocalHost($host) || $scheme !== 'https') {
            return new WebsiteHealthCheckResult(
                key: 'ssl_certificate',
                label: 'SSL certificate',
                status: WebsiteHealthStatus::Skipped,
                message: 'SSL check skipped for non-HTTPS or local development URLs.',
            );
        }

        $port = (int) (parse_url($url, PHP_URL_PORT) ?: 443);
        $warningDays = (int) config('website-health.ssl_warning_days', 30);
        $started = hrtime(true);

        try {
            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                    'SNI_enabled' => true,
                    'peer_name' => $host,
                ],
            ]);

            $client = @stream_socket_client(
                "ssl://{$host}:{$port}",
                $errno,
                $errstr,
                (int) config('website-health.http_timeout', 15),
                STREAM_CLIENT_CONNECT,
                $context,
            );

            if ($client === false) {
                throw new \RuntimeException($errstr !== '' ? $errstr : 'SSL connection failed');
            }

            $params = stream_context_get_params($client);
            fclose($client);

            $cert = $params['options']['ssl']['peer_certificate'] ?? null;

            if (! is_resource($cert) && ! is_object($cert)) {
                throw new \RuntimeException('Peer certificate not available.');
            }

            $parsed = openssl_x509_parse($cert);

            if ($parsed === false || ! isset($parsed['validTo_time_t'])) {
                throw new \RuntimeException('Could not parse certificate.');
            }

            $expiresAt = (int) $parsed['validTo_time_t'];
            $daysRemaining = (int) floor(($expiresAt - time()) / 86400);
            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);

            if ($daysRemaining < 0) {
                return new WebsiteHealthCheckResult(
                    key: 'ssl_certificate',
                    label: 'SSL certificate',
                    status: WebsiteHealthStatus::Unhealthy,
                    message: 'The certificate has expired. Response time '.$elapsedMs.' ms.',
                    responseTimeMs: $elapsedMs,
                );
            }

            if ($daysRemaining < $warningDays) {
                return new WebsiteHealthCheckResult(
                    key: 'ssl_certificate',
                    label: 'SSL certificate',
                    status: WebsiteHealthStatus::Warning,
                    message: "The certificate is valid for {$daysRemaining} more days (renewal recommended). Response time {$elapsedMs} ms.",
                    responseTimeMs: $elapsedMs,
                );
            }

            return new WebsiteHealthCheckResult(
                key: 'ssl_certificate',
                label: 'SSL certificate',
                status: WebsiteHealthStatus::Healthy,
                message: "The certificate is valid for {$daysRemaining} more days. Response time {$elapsedMs} ms.",
                responseTimeMs: $elapsedMs,
            );
        } catch (Throwable $exception) {
            $elapsedMs = (int) round((hrtime(true) - $started) / 1_000_000);

            return new WebsiteHealthCheckResult(
                key: 'ssl_certificate',
                label: 'SSL certificate',
                status: WebsiteHealthStatus::Warning,
                message: 'SSL check could not complete: '.$exception->getMessage().'. Response time '.$elapsedMs.' ms.',
                responseTimeMs: $elapsedMs,
            );
        }
    }

    protected function isLocalHost(string $host): bool
    {
        $host = strtolower($host);

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.test');
    }
}
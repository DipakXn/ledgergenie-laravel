<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use App\Support\Media\MediaStoragePaths;

class StorageChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $paths = [
            'Application storage' => storage_path(),
            'Logs' => storage_path('logs'),
            'Media uploads' => MediaStoragePaths::root(),
        ];

        $failed = [];

        foreach ($paths as $label => $path) {
            if (! $this->isWritableLocation($path)) {
                $failed[] = $label;
            }
        }

        if ($failed === []) {
            return new WebsiteHealthCheckResult(
                key: 'storage',
                label: 'Storage',
                status: WebsiteHealthStatus::Healthy,
                message: 'Application storage, logs, and media uploads are writable.',
            );
        }

        return new WebsiteHealthCheckResult(
            key: 'storage',
            label: 'Storage',
            status: WebsiteHealthStatus::Unhealthy,
            message: 'Not writable: '.implode(', ', $failed).'.',
        );
    }

    protected function isWritableLocation(string $path): bool
    {
        if (! is_dir($path)) {
            return false;
        }

        if (! is_writable($path)) {
            return false;
        }

        $probe = $path.DIRECTORY_SEPARATOR.'.health_write_'.uniqid('', true);

        if (@file_put_contents($probe, 'ok') === false) {
            return false;
        }

        @unlink($probe);

        return true;
    }
}
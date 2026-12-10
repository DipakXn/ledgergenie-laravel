<?php

namespace App\Services\WebsiteHealth\Checkers;

use App\Enums\WebsiteHealthStatus;
use App\Services\WebsiteHealth\WebsiteHealthCheckResult;
use App\Support\Media\MediaStoragePaths;

class DiskSpaceChecker
{
    public function check(): WebsiteHealthCheckResult
    {
        $storageRoot = storage_path();
        $mediaRoot = MediaStoragePaths::root();
        $warningPercent = (int) config('website-health.disk_warning_free_percent', 15);

        $storageMetrics = $this->volumeMetrics($storageRoot);

        if ($storageMetrics === null) {
            return new WebsiteHealthCheckResult(
                key: 'disk_space',
                label: 'Disk space',
                status: WebsiteHealthStatus::Skipped,
                message: 'Disk space could not be measured for application storage on this environment.',
            );
        }

        $sameVolume = $this->sameVolume($storageRoot, $mediaRoot);
        $mediaNote = $sameVolume
            ? 'Media uploads are on the same volume.'
            : 'Media uploads use a separate path; application storage is reported here.';

        $message = sprintf(
            'Application storage has %s free of %s (%.1f%% free). %s',
            $this->formatBytes($storageMetrics['free']),
            $this->formatBytes($storageMetrics['total']),
            $storageMetrics['free_percent'],
            $mediaNote,
        );

        $status = WebsiteHealthStatus::Healthy;

        if ($storageMetrics['free_percent'] < $warningPercent) {
            $status = WebsiteHealthStatus::Warning;
        }

        return new WebsiteHealthCheckResult(
            key: 'disk_space',
            label: 'Disk space',
            status: $status,
            message: $message,
        );
    }

    /**
     * @return array{free: int, total: int, free_percent: float}|null
     */
    protected function volumeMetrics(string $path): ?array
    {
        if (! is_dir($path)) {
            return null;
        }

        $free = @disk_free_space($path);
        $total = @disk_total_space($path);

        if ($free === false || $total === false || $total <= 0) {
            return null;
        }

        return [
            'free' => (int) $free,
            'total' => (int) $total,
            'free_percent' => round(((float) $free / (float) $total) * 100, 1),
        ];
    }

    protected function sameVolume(string $a, string $b): bool
    {
        $realA = realpath($a);
        $realB = realpath($b);

        if (! is_string($realA) || ! is_string($realB)) {
            return false;
        }

        return dirname($realA) === dirname($realB) || $realA === $realB;
    }

    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $value = (float) $bytes;
        $unit = 0;

        while ($value >= 1024 && $unit < count($units) - 1) {
            $value /= 1024;
            $unit++;
        }

        return round($value, 1).' '.$units[$unit];
    }
}
<?php

namespace App\Services\Maintenance;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;

class PublicWebsiteMaintenanceService
{
    public function isActive(): bool
    {
        return app()->isDownForMaintenance();
    }

    public function enable(): void
    {
        if ($this->isActive()) {
            return;
        }

        Artisan::call('down', ['--retry' => 15]);

        if (! $this->isActive()) {
            throw new RuntimeException('Failed to enable public website maintenance mode.');
        }
    }

    public function disable(): void
    {
        if (! $this->isActive()) {
            return;
        }

        Artisan::call('up');

        if ($this->isActive()) {
            throw new RuntimeException('Failed to disable public website maintenance mode.');
        }
    }
}
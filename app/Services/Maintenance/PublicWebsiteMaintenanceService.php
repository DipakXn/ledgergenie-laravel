<?php

namespace App\Services\Maintenance;

use App\Support\Maintenance\MaintenanceRouteExclusions;
use Illuminate\Foundation\Events\MaintenanceModeEnabled;
use Illuminate\Support\Str;
use RuntimeException;

class PublicWebsiteMaintenanceService
{
    public function isActive(): bool
    {
        return app()->isDownForMaintenance();
    }

    /**
     * @return string Bypass secret for emergency URL (only when freshly enabled).
     */
    public function enable(): string
    {
        $secret = Str::random(32);

        if ($this->isActive()) {
            $this->activateMaintenance($secret);

            return $secret;
        }

        $this->activateMaintenance($secret);

        if (! $this->isActive()) {
            throw new RuntimeException('Failed to enable public website maintenance mode.');
        }

        return $secret;
    }

    public function disable(): void
    {
        if (! $this->isActive()) {
            return;
        }

        app()->maintenanceMode()->deactivate();

        $maintenancePhp = storage_path('framework/maintenance.php');

        if (is_file($maintenancePhp)) {
            unlink($maintenancePhp);
        }

        if (app()->isDownForMaintenance()) {
            throw new RuntimeException('Failed to disable public website maintenance mode.');
        }
    }

    public static function maintenanceSecret(): ?string
    {
        if (! app()->isDownForMaintenance()) {
            return null;
        }

        try {
            $data = app()->maintenanceMode()->data();

            $secret = $data['secret'] ?? null;

            return is_string($secret) && $secret !== '' ? $secret : null;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function activateMaintenance(string $secret): void
    {
        $payload = [
            'except' => MaintenanceRouteExclusions::paths(),
            'redirect' => null,
            'retry' => 15,
            'refresh' => null,
            'secret' => $secret,
            'status' => 503,
            'template' => null,
        ];

        app()->maintenanceMode()->activate($payload);

        file_put_contents(
            storage_path('framework/maintenance.php'),
            file_get_contents(base_path('vendor/laravel/framework/src/Illuminate/Foundation/Console/stubs/maintenance-mode.stub'))
        );

        app('events')->dispatch(new MaintenanceModeEnabled());
    }
}
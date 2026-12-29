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
     * Enable maintenance mode, or refresh options while keeping an existing bypass secret.
     *
     * @return string Active bypass secret.
     */
    public function enable(): string
    {
        if ($this->isActive()) {
            $secret = static::maintenanceSecret() ?? Str::random(32);
            $this->activateMaintenance($secret);

            return $secret;
        }

        $secret = Str::random(32);
        $this->activateMaintenance($secret);

        if (! $this->isActive()) {
            throw new RuntimeException('Failed to enable public website maintenance mode.');
        }

        return $secret;
    }

    /**
     * @return string New bypass secret.
     */
    public function regenerateBypassSecret(): string
    {
        if (! $this->isActive()) {
            throw new RuntimeException('Maintenance mode is not enabled.');
        }

        $secret = Str::random(32);
        $this->activateMaintenance($secret);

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
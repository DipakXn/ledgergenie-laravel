<?php

namespace App\Services\Maintenance;

class MaintenancePathGuard
{
    /**
     * Verify filesystem paths required before exposing compiled-view maintenance in admin.
     *
     * bootstrap/cache is included because other optimization clears (route/config) rely on
     * it on cPanel deployments, even though view:clear only writes under storage/.
     */
    public function canRunCompiledViewClear(): bool
    {
        return $this->isWritableDirectory(config('view.compiled'))
            && $this->isWritableDirectory($this->bootstrapCachePath());
    }

    public function canRunFrameworkCacheClear(): bool
    {
        return $this->isWritableDirectory($this->bootstrapCachePath());
    }

    protected function bootstrapCachePath(): string
    {
        return base_path('bootstrap/cache');
    }

    protected function isWritableDirectory(?string $path): bool
    {
        if (! is_string($path) || $path === '') {
            return false;
        }

        if (! is_dir($path)) {
            return false;
        }

        return is_writable($path);
    }
}

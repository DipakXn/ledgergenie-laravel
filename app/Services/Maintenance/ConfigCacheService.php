<?php

namespace App\Services\Maintenance;

use Illuminate\Support\Facades\Artisan;

/**
 * Clears the cached configuration file (config:clear).
 */
class ConfigCacheService
{
    public function clearConfigCache(): void
    {
        Artisan::call('config:clear');
    }
}

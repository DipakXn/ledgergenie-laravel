<?php

namespace App\Services\Maintenance;

use Illuminate\Support\Facades\Artisan;

/**
 * Clears the cached route file (route:clear).
 */
class RouteCacheService
{
    public function clearRouteCache(): void
    {
        Artisan::call('route:clear');
    }
}

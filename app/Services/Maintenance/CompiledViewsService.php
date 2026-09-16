<?php

namespace App\Services\Maintenance;

use Illuminate\Support\Facades\Artisan;

/**
 * Clears compiled Blade views only (view:clear).
 *
 * Does not clear application cache, routes, config, events, Filament caches,
 * or run optimize:clear / clear-compiled.
 */
class CompiledViewsService
{
    public function clearCompiledViews(): void
    {
        Artisan::call('view:clear');
    }
}

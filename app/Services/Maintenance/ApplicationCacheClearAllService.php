<?php

namespace App\Services\Maintenance;

use App\Services\ApplicationCacheService;

/**
 * Clears configuration, route, view, and application caches in a fixed order.
 *
 * Does not run optimize:clear and does not clear events, Filament caches, or other
 * bootstrap compiled metadata beyond what these four steps remove.
 */
class ApplicationCacheClearAllService
{
    public function __construct(
        protected ConfigCacheService $configCache,
        protected RouteCacheService $routeCache,
        protected CompiledViewsService $compiledViews,
        protected ApplicationCacheService $applicationCache,
    ) {}

    public function clearAll(): void
    {
        $this->configCache->clearConfigCache();
        $this->routeCache->clearRouteCache();
        $this->compiledViews->clearCompiledViews();
        $this->applicationCache->clearApplicationCache();
    }
}

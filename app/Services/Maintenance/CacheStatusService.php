<?php

namespace App\Services\Maintenance;

class CacheStatusService
{
    public function defaultStore(): string
    {
        return (string) config('cache.default', 'file');
    }

    public function configurationCached(): bool
    {
        return app()->configurationIsCached();
    }

    public function routesCached(): bool
    {
        return app()->routesAreCached();
    }

    /**
     * @return array{cache_store: string, configuration_cached: bool, route_cached: bool}
     */
    public function toArray(): array
    {
        return [
            'cache_store' => $this->defaultStore(),
            'configuration_cached' => $this->configurationCached(),
            'route_cached' => $this->routesCached(),
        ];
    }
}

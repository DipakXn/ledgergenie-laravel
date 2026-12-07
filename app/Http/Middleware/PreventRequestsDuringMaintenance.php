<?php

namespace App\Http\Middleware;

use App\Support\Maintenance\MaintenanceRouteExclusions;
use Closure;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    public function handle($request, Closure $next)
    {
        if ($this->inExceptArray($request)) {
            return $next($request);
        }

        return parent::handle($request, $next);
    }

    public function getExcludedPaths(): array
    {
        return array_values(array_unique(array_merge(
            MaintenanceRouteExclusions::paths(),
            static::$neverPrevent,
        )));
    }
}
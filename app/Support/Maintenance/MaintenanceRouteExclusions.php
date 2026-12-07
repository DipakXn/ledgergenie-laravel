<?php

namespace App\Support\Maintenance;

final class MaintenanceRouteExclusions
{
    /**
     * URI patterns reachable while Laravel maintenance mode is active.
     *
     * @return list<string>
     */
    public static function paths(): array
    {
        return [
            'up',
            'lg-admin',
            'lg-admin/*',
            'livewire/*',
            'livewire-*',
            'livewire-*/*',
        ];
    }
}
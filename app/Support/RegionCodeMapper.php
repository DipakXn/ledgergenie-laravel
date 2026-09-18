<?php

namespace App\Support;

class RegionCodeMapper
{
    /**
     * Map a human-readable country name to an ISO 3166-1 alpha-2 region code.
     */
    public static function toRegionCode(?string $countryName): ?string
    {
        if (blank($countryName)) {
            return null;
        }

        $map = config('region_codes', []);

        return $map[$countryName] ?? null;
    }
}

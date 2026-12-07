<?php

namespace App\Support\Maintenance;

use App\Models\User;
use App\Services\Maintenance\PublicWebsiteMaintenanceService;
use Illuminate\Foundation\Http\MaintenanceModeBypassCookie;
use Illuminate\Support\Facades\Cookie;

final class MaintenanceBypass
{
    public static function queueCookieForSecret(string $secret): void
    {
        Cookie::queue(MaintenanceModeBypassCookie::create($secret));
    }

    public static function queueCookieIfEligible(?User $user): void
    {
        if ($user === null || ! app()->isDownForMaintenance()) {
            return;
        }

        if (! MaintenanceCapabilities::canManagePublicMaintenance($user)) {
            return;
        }

        $secret = PublicWebsiteMaintenanceService::maintenanceSecret();

        if ($secret === null || $secret === '') {
            return;
        }

        static::queueCookieForSecret($secret);
    }
}
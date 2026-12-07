<?php

namespace App\Support\Maintenance;

use App\Models\User;
use App\Support\Admin\AdminCapabilities;

final class MaintenanceCapabilities
{
    public const ABILITY_MANAGE_PUBLIC_MAINTENANCE = 'admin.website_settings_maintenance';

    public static function canManagePublicMaintenance(?User $user): bool
    {
        return AdminCapabilities::allows($user, self::ABILITY_MANAGE_PUBLIC_MAINTENANCE);
    }
}
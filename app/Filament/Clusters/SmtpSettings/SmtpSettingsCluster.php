<?php

namespace App\Filament\Clusters\SmtpSettings;

use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;

class SmtpSettingsCluster extends Cluster
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && in_array($user->role ?? null, ['super_admin', 'admin'], true);
    }

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'SMTP Settings';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 25;

    protected static ?string $clusterBreadcrumb = 'SMTP Settings';

    protected static ?string $slug = 'smtp-settings';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}

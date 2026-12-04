<?php

namespace App\Filament\Clusters\SmtpSettings;

use App\Support\Admin\AdminCapabilities;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;

class SmtpSettingsCluster extends Cluster
{
    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.smtp');
    }

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'SMTP Settings';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 25;

    protected static ?string $clusterBreadcrumb = 'SMTP Settings';

    protected static ?string $slug = 'smtp-settings';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}

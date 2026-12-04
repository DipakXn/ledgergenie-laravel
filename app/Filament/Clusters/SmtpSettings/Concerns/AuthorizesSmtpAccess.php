<?php

namespace App\Filament\Clusters\SmtpSettings\Concerns;

use App\Support\Admin\AdminCapabilities;

trait AuthorizesSmtpAccess
{
    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.smtp');
    }

    public function getHeading(): string | \Illuminate\Contracts\Support\Htmlable | null
    {
        return 'SMTP Settings';
    }

    public function getPageClasses(): array
    {
        return ['lg-smtp-page'];
    }
}

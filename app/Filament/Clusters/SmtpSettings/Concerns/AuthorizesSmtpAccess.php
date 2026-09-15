<?php

namespace App\Filament\Clusters\SmtpSettings\Concerns;

trait AuthorizesSmtpAccess
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && in_array($user->role ?? null, ['super_admin', 'admin'], true);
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

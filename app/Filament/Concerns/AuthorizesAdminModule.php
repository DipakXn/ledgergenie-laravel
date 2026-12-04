<?php

namespace App\Filament\Concerns;

use App\Support\Admin\AdminCapabilities;
use Illuminate\Database\Eloquent\Model;

trait AuthorizesAdminModule
{
    protected static function adminAbilityName(): string
    {
        return static::$adminAbility ?? '';
    }

    public static function canViewAny(): bool
    {
        return AdminCapabilities::allows(auth()->user(), static::adminAbilityName());
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }
}
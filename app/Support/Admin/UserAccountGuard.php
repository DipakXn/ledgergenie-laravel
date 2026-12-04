<?php

namespace App\Support\Admin;

use App\Enums\UserRole;
use App\Models\User;

class UserAccountGuard
{
    public static function isEditingSelf(User $actor, User $record): bool
    {
        return $actor->getKey() === $record->getKey();
    }

    public static function isLastActiveSuperAdmin(User $user): bool
    {
        if ($user->role !== UserRole::SuperAdmin || ! $user->isActive()) {
            return false;
        }

        $activeSuperAdmins = User::query()
            ->where('role', UserRole::SuperAdmin->value)
            ->where('is_active', true)
            ->count();

        return $activeSuperAdmins === 1;
    }

    public static function roleChangeDisabled(?User $actor, ?User $record): bool
    {
        if (! $actor instanceof User || ! $record instanceof User) {
            return false;
        }

        return static::isEditingSelf($actor, $record)
            || static::isLastActiveSuperAdmin($record);
    }

    public static function deactivateDisabled(?User $actor, ?User $record): bool
    {
        if (! $actor instanceof User || ! $record instanceof User) {
            return false;
        }

        return static::isEditingSelf($actor, $record)
            || static::isLastActiveSuperAdmin($record);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function enforceAccountRules(User $actor, User $record, array $data): array
    {
        if (static::isEditingSelf($actor, $record)) {
            $data['role'] = $record->role instanceof UserRole
                ? $record->role->value
                : $record->role;
            $data['is_active'] = $record->is_active;
        }

        if (static::isLastActiveSuperAdmin($record)) {
            $data['role'] = UserRole::SuperAdmin->value;
            $data['is_active'] = true;
        }

        return $data;
    }
}
<?php

namespace App\Support\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Arr;

class AdminCapabilities
{
    public static function allows(?User $user, string $ability): bool
    {
        if ($user === null || ! $user->isActive()) {
            return false;
        }

        $role = $user->role instanceof UserRole
            ? $user->role->value
            : (string) ($user->role ?? '');

        /** @var array<string, list<string>> $abilities */
        $abilities = config('admin-capabilities.abilities', []);
        $allowedRoles = $abilities[$ability] ?? [];

        return in_array($role, $allowedRoles, true);
    }

    /**
     * @return array<string, string>
     */
    public static function assignableRoleOptionsFor(?User $actor): array
    {
        if ($actor === null) {
            return [];
        }

        $all = UserRole::options();

        if (static::allows($actor, 'admin.users.manage_super_admin')) {
            return $all;
        }

        if (static::allows($actor, 'admin.users')) {
            return Arr::only($all, [
                UserRole::Admin->value,
                UserRole::Author->value,
            ]);
        }

        return [];
    }

    /**
     * @return list<string>
     */
    public static function assignableRoleValuesFor(?User $actor): array
    {
        return array_keys(static::assignableRoleOptionsFor($actor));
    }

    public static function canManageUser(?User $actor, User $target): bool
    {
        if ($actor === null) {
            return false;
        }

        if (! static::allows($actor, 'admin.users')) {
            return false;
        }

        $targetRole = $target->role instanceof UserRole
            ? $target->role
            : UserRole::tryFrom((string) $target->role);

        if ($targetRole === UserRole::SuperAdmin) {
            return static::allows($actor, 'admin.users.manage_super_admin');
        }

        return true;
    }
}
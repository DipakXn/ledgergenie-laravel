<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Admin\AdminCapabilities;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return AdminCapabilities::allows($actor, 'admin.users');
    }

    public function view(User $actor, User $target): bool
    {
        return AdminCapabilities::canManageUser($actor, $target);
    }

    public function create(User $actor): bool
    {
        return AdminCapabilities::allows($actor, 'admin.users');
    }

    public function update(User $actor, User $target): bool
    {
        return AdminCapabilities::canManageUser($actor, $target);
    }

    public function delete(User $actor, User $target): bool
    {
        if (! AdminCapabilities::canManageUser($actor, $target)) {
            return false;
        }

        if ($actor->id === $target->id) {
            return false;
        }

        $targetRole = $target->role instanceof UserRole
            ? $target->role
            : UserRole::tryFrom((string) $target->role);

        if ($targetRole === UserRole::SuperAdmin) {
            $remaining = User::query()
                ->where('role', UserRole::SuperAdmin->value)
                ->whereKeyNot($target->getKey())
                ->count();

            return $remaining > 0;
        }

        return true;
    }

    public function assignRole(User $actor, UserRole $role): bool
    {
        return in_array($role->value, AdminCapabilities::assignableRoleValuesFor($actor), true);
    }
}
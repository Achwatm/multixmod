<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee);
    }

    public function view(User $user, User $member): bool
    {
        return $user->canSee($member);
    }

    public function create(User $user): bool
    {
        return $user->assignableRoles() !== [];
    }

    public function update(User $user, User $member): bool
    {
        return $user->canManage($member);
    }

    public function toggleStatus(User $user, User $member): bool
    {
        return $user->isNot($member) && $user->canManage($member);
    }
}

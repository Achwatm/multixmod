<?php

namespace App\Policies;

use App\Models\Staff;

class StaffPolicy
{
    public function viewAny(Staff $staff): bool
    {
        return true;
    }

    public function view(Staff $staff, Staff $member): bool
    {
        return $staff->canSee($member);
    }

    public function create(Staff $staff): bool
    {
        return $staff->assignableRoles() !== [];
    }

    public function update(Staff $staff, Staff $member): bool
    {
        return $staff->canManage($member);
    }

    public function toggleStatus(Staff $staff, Staff $member): bool
    {
        return $staff->isNot($member) && $staff->canManage($member);
    }
}

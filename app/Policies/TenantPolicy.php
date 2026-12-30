<?php

namespace App\Policies;

use App\Enums\StaffRole;
use App\Models\Staff;
use App\Models\Tenant;

class TenantPolicy
{
    public function viewAny(Staff $staff): bool
    {
        return true;
    }

    public function view(Staff $staff, Tenant $tenant): bool
    {
        return $staff->canAccessTenant($tenant);
    }

    public function update(Staff $staff, Tenant $tenant): bool
    {
        return $staff->canAccessTenant($tenant) && $staff->hasRole(StaffRole::Admin, StaffRole::Manager);
    }
}

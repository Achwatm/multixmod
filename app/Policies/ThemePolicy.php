<?php

namespace App\Policies;

use App\Models\Staff;
use App\Models\Theme;

class ThemePolicy
{
    public function viewAny(Staff $staff): bool
    {
        return true;
    }

    public function view(Staff $staff, Theme $theme): bool
    {
        return true;
    }

    public function create(Staff $staff): bool
    {
        return $staff->isAdmin();
    }

    public function update(Staff $staff, Theme $theme): bool
    {
        return $staff->isAdmin();
    }

    public function delete(Staff $staff, Theme $theme): bool
    {
        $inUse = $theme->tenants_count ?? $theme->tenants()->count();

        return $staff->isAdmin() && $inUse === 0;
    }
}

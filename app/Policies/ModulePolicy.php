<?php

namespace App\Policies;

use App\Models\Module;
use App\Models\Staff;

class ModulePolicy
{
    public function viewAny(Staff $staff): bool
    {
        return true;
    }

    public function view(Staff $staff, Module $module): bool
    {
        return true;
    }

    public function update(Staff $staff, Module $module): bool
    {
        return $staff->isAdmin();
    }
}

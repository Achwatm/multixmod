<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

#[Fillable(['name', 'domain', 'database'])]
class Tenant extends BaseTenant
{
    /**
     * Staff members who have been granted access to this tenant.
     *
     * @return BelongsToMany<Staff, $this>
     */
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(Staff::class)
            ->using(StaffTenant::class)
            ->withPivot('role')
            ->withTimestamps();
    }
}

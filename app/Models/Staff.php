<?php

namespace App\Models;

use App\Enums\StaffRole;
use Database\Factories\StaffFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

/**
 * Platform staff (admins, managers, support) stored in the landlord database.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Staff extends Authenticatable
{
    /** @use HasFactory<StaffFactory> */
    use HasFactory, Notifiable, UsesLandlordConnection;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tenants this staff member has been granted access to.
     *
     * @return BelongsToMany<Tenant, $this>
     */
    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class)
            ->using(StaffTenant::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * The staff member's role for the given tenant, or null without access.
     */
    public function roleFor(Tenant $tenant): ?StaffRole
    {
        return $this->tenants()->whereKey($tenant->getKey())->first()?->pivot->role;
    }

    public function hasRoleFor(Tenant $tenant, StaffRole ...$roles): bool
    {
        return in_array($this->roleFor($tenant), $roles, true);
    }
}

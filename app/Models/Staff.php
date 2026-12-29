<?php

namespace App\Models;

use App\Enums\StaffRole;
use App\Enums\ThemeMode;
use Database\Factories\StaffFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

/**
 * Platform staff (admins, managers, support) stored in the landlord database.
 */
#[Fillable(['name', 'email', 'password', 'role', 'theme'])]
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
            'role' => StaffRole::class,
            'theme' => ThemeMode::class,
        ];
    }

    /**
     * Tenants this staff member is assigned to. Admins can access all tenants regardless.
     *
     * @return BelongsToMany<Tenant, $this>
     */
    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class)->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role === StaffRole::Admin;
    }

    public function hasRole(StaffRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Tenants this staff member can access: all of them for admins, otherwise only assigned ones.
     *
     * @return Builder<Tenant>
     */
    public function accessibleTenants(): Builder
    {
        return $this->isAdmin()
            ? Tenant::query()
            : Tenant::query()->whereIn('id', $this->tenants()->select('tenants.id'));
    }

    public function canAccessTenant(Tenant $tenant): bool
    {
        return $this->isAdmin() || $this->tenants()->whereKey($tenant->getKey())->exists();
    }
}

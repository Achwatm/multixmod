<?php

namespace App\Models;

use App\Enums\StaffRole;
use App\Enums\ThemeMode;
use Database\Factories\StaffFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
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
            'is_active' => 'boolean',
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

    /**
     * @param  Builder<Staff>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, Staff $viewer): void
    {
        match ($viewer->role) {
            StaffRole::Admin => null,
            StaffRole::Manager => $query->where(fn (Builder $query) => $query
                ->where('role', StaffRole::Support->value)
                ->orWhere(fn (Builder $query) => $query->where('role', StaffRole::Manager->value)->where('is_active', true))),
            StaffRole::Support => $query->where('role', StaffRole::Support->value)->where('is_active', true),
        };
    }

    public function canSee(Staff $other): bool
    {
        return match ($this->role) {
            StaffRole::Admin => true,
            StaffRole::Manager => $other->role === StaffRole::Support || ($other->role === StaffRole::Manager && $other->is_active),
            StaffRole::Support => $other->role === StaffRole::Support && $other->is_active,
        };
    }

    /**
     * @return list<StaffRole>
     */
    public function assignableRoles(): array
    {
        return match ($this->role) {
            StaffRole::Admin => StaffRole::cases(),
            StaffRole::Manager => [StaffRole::Support],
            StaffRole::Support => [],
        };
    }

    public function canManage(Staff $other): bool
    {
        return in_array($other->role, $this->assignableRoles(), true);
    }
}

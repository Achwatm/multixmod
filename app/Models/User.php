<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\TenantRole;
use App\Enums\ThemeMode;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * A tenant's own user, stored in that tenant's database.
 *
 * The role is intentionally not fillable, so it can't be set through mass assignment
 * (e.g. a registration form); assign it explicitly.
 */
#[Fillable(['name', 'email', 'password', 'theme'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, UsesTenantConnection;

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
            'role' => TenantRole::class,
            'theme' => ThemeMode::class,
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === TenantRole::Admin;
    }

    public function hasRole(TenantRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    #[Scope]
    protected function visibleTo(Builder $query, User $viewer): void
    {
        match ($viewer->role) {
            TenantRole::Admin => null,
            TenantRole::Employee => $query->where('role', TenantRole::Client->value),
            TenantRole::Client => $query->whereRaw('1 = 0'),
        };
    }

    public function canSee(User $other): bool
    {
        return match ($this->role) {
            TenantRole::Admin => true,
            TenantRole::Employee => $other->role === TenantRole::Client,
            TenantRole::Client => false,
        };
    }

    /**
     * @return list<TenantRole>
     */
    public function assignableRoles(): array
    {
        return match ($this->role) {
            TenantRole::Admin => TenantRole::cases(),
            TenantRole::Employee => [TenantRole::Client],
            TenantRole::Client => [],
        };
    }

    public function canManage(User $other): bool
    {
        return in_array($other->role, $this->assignableRoles(), true);
    }
}

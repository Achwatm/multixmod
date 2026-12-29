<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\TenantRole;
use App\Enums\ThemeMode;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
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
}

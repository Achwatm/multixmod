<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee) && (bool) Tenant::current()?->hasModule(Client::class);
    }

    public function view(User $user, Client $client): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Client $client): bool
    {
        return $this->viewAny($user);
    }

    public function toggleStatus(User $user, Client $client): bool
    {
        return $this->viewAny($user);
    }
}

<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;

class TicketCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee) && (bool) Tenant::current()?->hasModule(Ticket::class);
    }

    public function view(User $user, TicketCategory $category): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, TicketCategory $category): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, TicketCategory $category): bool
    {
        return $this->viewAny($user);
    }
}

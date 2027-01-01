<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\User;

/**
 * Admins and employees work on every ticket; clients open tickets and see only their own.
 */
class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->moduleActive();
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $this->moduleActive() && ($this->isAgent($user) || $ticket->requester_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $this->moduleActive();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $this->moduleActive() && $this->isAgent($user);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $this->moduleActive() && $this->isAgent($user);
    }

    private function moduleActive(): bool
    {
        return (bool) Tenant::current()?->hasModule(Ticket::class);
    }

    private function isAgent(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee);
    }
}

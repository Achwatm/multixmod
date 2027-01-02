<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Tenant;
use App\Models\User;

/**
 * Everyone chats in the chats they are in; admins and employees create groups and manage the groups they are in.
 */
class ConversationPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) Tenant::current()?->hasModule(Message::class);
    }

    public function view(User $user, Conversation $conversation): bool
    {
        return $this->viewAny($user) && $conversation->hasParticipant($user);
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation);
    }

    public function createGroup(User $user): bool
    {
        return $this->viewAny($user) && $this->isAgent($user);
    }

    public function manageMembers(User $user, Conversation $conversation): bool
    {
        return $conversation->isGroup() && $this->isAgent($user) && $this->view($user, $conversation);
    }

    public function leave(User $user, Conversation $conversation): bool
    {
        return $conversation->isGroup() && $this->view($user, $conversation);
    }

    private function isAgent(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee);
    }
}

<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\Tenant;
use App\Models\User;

/**
 * Single inbox messages are only for the person they were sent to. Chat messages go through the ConversationPolicy.
 */
class MessagePolicy
{
    public function view(User $user, Message $message): bool
    {
        return (bool) Tenant::current()?->hasModule(Message::class) && $message->isInbox() && $message->recipient_id === $user->id;
    }

    public function update(User $user, Message $message): bool
    {
        return $this->view($user, $message);
    }
}

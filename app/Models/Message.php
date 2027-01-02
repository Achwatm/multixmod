<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * A message in a chat, or a single message in one person's inbox (with no sender when the system sends it).
 * Either can be about an order or a ticket.
 */
#[Fillable(['user_id', 'recipient_id', 'subject', 'body', 'is_system', 'related_type', 'related_id', 'read_at'])]
class Message extends Model
{
    use UsesTenantConnection;

    /**
     * The modules a message can point to, as stored in related_type.
     */
    public const RELATED = [
        'order' => Order::class,
        'ticket' => Ticket::class,
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Message $message) {
            if (! $message->conversation_id) {
                return;
            }

            $message->conversation()->update(['last_message_at' => $message->created_at]);

            if ($message->user_id) {
                $message->conversation->participants()->updateExistingPivot($message->user_id, ['last_read_message_id' => $message->id]);
            }
        });
    }

    /**
     * Puts a single message in each recipient's inbox. Without a sender it comes from the system.
     *
     * @param  User|iterable<User>  $recipients
     */
    public static function sendToInbox(User|iterable $recipients, string $subject, string $body, ?Model $related = null, ?User $sender = null): void
    {
        foreach ($recipients instanceof User ? [$recipients] : $recipients as $recipient) {
            static::create([
                'recipient_id' => $recipient->id,
                'user_id' => $sender?->id,
                'subject' => $subject,
                'body' => $body,
                'related_type' => $related?->getMorphClass(),
                'related_id' => $related?->getKey(),
            ]);
        }
    }

    public function isInbox(): bool
    {
        return $this->conversation_id === null;
    }

    /**
     * Who the message is from, as shown in lists.
     */
    public function senderName(): string
    {
        return $this->user_id ? ($this->sender?->name ?? 'Former user') : 'System';
    }

    /**
     * The order or ticket behind a key like "order:12".
     */
    public static function findRelated(?string $key): ?Model
    {
        [$type, $id] = array_pad(explode(':', (string) $key, 2), 2, null);
        $model = self::RELATED[$type] ?? null;

        return $model && ctype_digit((string) $id) ? $model::query()->find($id) : null;
    }

    /**
     * Recent orders and tickets the user can open, for the "About" menu when writing.
     *
     * @return array<string, array<string, string>>
     */
    public static function relatedOptions(User $user): array
    {
        $options = [];

        if ($user->can('viewAny', Order::class)) {
            $options['Orders'] = Order::query()->visibleTo($user)->with(['client', 'creator'])->latest('ordered_at')->limit(30)->get()
                ->mapWithKeys(fn (Order $order) => ["order:{$order->id}" => "{$order->order_number}, {$order->customerName()}"])->all();
        }

        if ($user->can('viewAny', Ticket::class)) {
            $options['Tickets'] = Ticket::query()->visibleTo($user)->latest('last_activity_at')->limit(30)->get()
                ->mapWithKeys(fn (Ticket $ticket) => ["ticket:{$ticket->id}" => "{$ticket->ticket_number} {$ticket->subject}"])->all();
        }

        return array_filter($options);
    }

    /**
     * Messages in the user's own chats and inbox.
     *
     * @param  Builder<Message>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        $query->where(fn ($query) => $query
            ->whereHas('conversation.participants', fn ($query) => $query->whereKey($user->id))
            ->orWhere(fn ($query) => $query->whereNull('conversation_id')->where('recipient_id', $user->id)));
    }

    /**
     * The single messages sent to the user.
     *
     * @param  Builder<Message>  $query
     */
    #[Scope]
    protected function inbox(Builder $query, User $user): void
    {
        $query->whereNull('conversation_id')->where('recipient_id', $user->id);
    }

    /**
     * @param  Builder<Message>  $query
     */
    #[Scope]
    protected function about(Builder $query, Model $related): void
    {
        $query->where('related_type', $related->getMorphClass())->where('related_id', $related->getKey());
    }

    /**
     * The order or ticket number shown on the message.
     */
    public function relatedLabel(): ?string
    {
        return match (true) {
            $this->related instanceof Order => $this->related->order_number,
            $this->related instanceof Ticket => "{$this->related->ticket_number} {$this->related->subject}",
            default => null,
        };
    }

    /**
     * @return BelongsTo<Conversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function related(): MorphTo
    {
        return $this->morphTo();
    }
}

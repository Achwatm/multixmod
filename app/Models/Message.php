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
 * One message in a chat, optionally about an order or a ticket.
 */
#[Fillable(['user_id', 'body', 'is_system', 'related_type', 'related_id'])]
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
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Message $message) {
            $message->conversation()->update(['last_message_at' => $message->created_at]);

            if ($message->user_id) {
                $message->conversation->participants()->updateExistingPivot($message->user_id, ['last_read_message_id' => $message->id]);
            }
        });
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
     * Messages in the user's own chats.
     *
     * @param  Builder<Message>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        $query->whereHas('conversation.participants', fn ($query) => $query->whereKey($user->id));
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
     * @return MorphTo<Model, $this>
     */
    public function related(): MorphTo
    {
        return $this->morphTo();
    }
}

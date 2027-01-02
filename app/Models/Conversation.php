<?php

namespace App\Models;

use App\Enums\ConversationType;
use App\Enums\TenantRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * A direct chat between two people or a named group chat. Everyone only sees the chats they are in.
 */
#[Fillable(['type', 'name', 'created_by', 'last_message_at'])]
class Conversation extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => ConversationType::class,
            'last_message_at' => 'datetime',
        ];
    }

    public function isGroup(): bool
    {
        return $this->type === ConversationType::Group;
    }

    /**
     * The chat both people are in, created on the first message.
     */
    public static function directBetween(User $user, User $other): self
    {
        $existing = static::query()
            ->where('type', ConversationType::Direct)
            ->whereHas('participants', fn ($query) => $query->whereKey($user->id))
            ->whereHas('participants', fn ($query) => $query->whereKey($other->id))
            ->first();

        if ($existing) {
            return $existing;
        }

        $conversation = static::create(['type' => ConversationType::Direct, 'created_by' => $user->id]);
        $conversation->participants()->attach([$user->id, $other->id]);

        return $conversation;
    }

    /**
     * People a user may start a direct chat with: clients only write to admins and employees.
     *
     * @return Collection<int, User>
     */
    public static function recipientsFor(User $user): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->when($user->role === TenantRole::Client, fn ($query) => $query->whereIn('role', [TenantRole::Admin->value, TenantRole::Employee->value]))
            ->orderBy('name')
            ->get();
    }

    /**
     * Unread messages from others in all of the user's chats, for the badge in the top bar.
     */
    public static function unreadCountFor(User $user): int
    {
        return Message::query()
            ->join('conversation_user as reader', function ($join) use ($user) {
                $join->on('reader.conversation_id', '=', 'messages.conversation_id')->where('reader.user_id', $user->id);
            })
            ->whereColumn('messages.id', '>', DB::raw('coalesce(reader.last_read_message_id, 0)'))
            ->where(fn ($query) => $query->whereNull('messages.user_id')->orWhere('messages.user_id', '!=', $user->id))
            ->count();
    }

    /**
     * @param  Builder<Conversation>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        $query->whereHas('participants', fn ($query) => $query->whereKey($user->id));
    }

    /**
     * Adds an unread_count for the user to every chat in the list.
     *
     * @param  Builder<Conversation>  $query
     */
    #[Scope]
    protected function withUnreadCount(Builder $query, User $user): void
    {
        $query->withCount(['messages as unread_count' => function ($query) use ($user) {
            $query->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', '!=', $user->id))
                ->whereRaw('messages.id > coalesce((select last_read_message_id from conversation_user where conversation_user.conversation_id = messages.conversation_id and conversation_user.user_id = ?), 0)', [$user->id]);
        }]);
    }

    public function hasParticipant(User $user): bool
    {
        return $this->relationLoaded('participants')
            ? $this->participants->contains('id', $user->id)
            : $this->participants()->whereKey($user->id)->exists();
    }

    /**
     * The group's name, or the other person in a direct chat.
     */
    public function title(User $viewer): string
    {
        if ($this->isGroup()) {
            return $this->name;
        }

        return $this->otherParticipant($viewer)?->name ?? 'Former user';
    }

    public function otherParticipant(User $viewer): ?User
    {
        return $this->participants->firstWhere('id', '!=', $viewer->id);
    }

    public function markReadBy(User $user): void
    {
        $latest = $this->messages()->max('id');

        if ($latest) {
            $this->participants()->updateExistingPivot($user->id, ['last_read_message_id' => $latest]);
        }
    }

    /**
     * Records a line like "Anna added Tom" in the chat.
     */
    public function addSystemMessage(string $body): Message
    {
        return $this->messages()->create(['body' => $body, 'is_system' => true]);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('last_read_message_id')->withTimestamps()->orderBy('name');
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * @return HasOne<Message, $this>
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

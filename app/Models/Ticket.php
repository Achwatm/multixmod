<?php

namespace App\Models;

use App\Enums\TenantRole;
use App\Enums\TicketPriority;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

#[Fillable([
    'subject', 'description', 'requester_id', 'assigned_to', 'category_id',
    'priority', 'status', 'source', 'due_at',
])]
class Ticket extends Model
{
    use SoftDeletes, UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'source' => TicketSource::class,
            'due_at' => 'datetime',
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            $ticket->ticket_number ??= static::nextNumber();
            $ticket->status ??= TicketStatus::Open;
            $ticket->source ??= TicketSource::Web;
            $ticket->due_at ??= now()->addHours($ticket->priority->slaHours());
        });

        static::saving(function (Ticket $ticket) {
            $ticket->last_activity_at = now();

            if ($ticket->isDirty('status')) {
                $ticket->resolved_at = $ticket->status->isDone() ? ($ticket->resolved_at ?? now()) : null;
                $ticket->closed_at = $ticket->status === TicketStatus::Closed ? ($ticket->closed_at ?? now()) : null;
            }
        });
    }

    /**
     * The next number in the TCK-00001 sequence, counting deleted tickets too so numbers are never reused.
     */
    public static function nextNumber(): string
    {
        $last = static::withTrashed()->where('ticket_number', 'like', 'TCK-%')->orderByDesc('id')->value('ticket_number');

        return 'TCK-'.str_pad((string) ((int) substr((string) $last, 4) + 1), 5, '0', STR_PAD_LEFT);
    }

    public function getRouteKeyName(): string
    {
        return 'ticket_number';
    }

    /**
     * Used by the shared delete modal.
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => "{$this->ticket_number} {$this->subject}");
    }

    public function isOverdue(): bool
    {
        return $this->due_at !== null && ! $this->status->isDone() && $this->due_at->isPast();
    }

    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if (! $user->hasRole(TenantRole::Admin, TenantRole::Employee)) {
            $query->where('requester_id', $user->id);
        }
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return BelongsTo<TicketCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class);
    }

    /**
     * @return BelongsToMany<TicketField, $this>
     */
    public function ticketFields(): BelongsToMany
    {
        return $this->belongsToMany(TicketField::class, 'ticket_field_values')->withPivot('value')->withTimestamps();
    }
}

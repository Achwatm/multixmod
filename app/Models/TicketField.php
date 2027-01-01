<?php

namespace App\Models;

use App\Enums\FieldType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An extra piece of ticket data a tenant wants to keep, like an order number. Managed by staff.
 */
#[Fillable(['machine_name', 'display_name', 'type'])]
class TicketField extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => FieldType::class,
        ];
    }

    /**
     * @return BelongsToMany<Ticket, $this>
     */
    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'ticket_field_values')->withPivot('value')->withTimestamps();
    }
}

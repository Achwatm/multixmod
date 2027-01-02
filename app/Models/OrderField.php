<?php

namespace App\Models;

use App\Enums\FieldType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An extra piece of order data a tenant wants to keep, like a purchase order number. Managed by staff.
 */
#[Fillable(['machine_name', 'display_name', 'type'])]
class OrderField extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => FieldType::class,
        ];
    }

    /**
     * @return BelongsToMany<Order, $this>
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_field_values')->withPivot('value')->withTimestamps();
    }
}

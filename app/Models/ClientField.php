<?php

namespace App\Models;

use App\Enums\ClientFieldType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An extra piece of client data a tenant wants to keep, like a VAT number. Managed by staff.
 */
#[Fillable(['machine_name', 'display_name', 'type'])]
class ClientField extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => ClientFieldType::class,
        ];
    }

    /**
     * @return BelongsToMany<Client, $this>
     */
    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 'client_field_values')->withPivot('value')->withTimestamps();
    }
}

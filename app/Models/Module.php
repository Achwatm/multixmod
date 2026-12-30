<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

/**
 * A feature that can be switched on per tenant. Modules are added by the seeder, not in the app.
 */
#[Fillable(['name', 'description', 'model'])]
class Module extends Model
{
    use UsesLandlordConnection;

    /**
     * @return BelongsToMany<Tenant, $this>
     */
    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class)->withTimestamps();
    }

    public function modelExists(): bool
    {
        return class_exists($this->model);
    }
}

<?php

namespace App\Models;

use App\Enums\FieldType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An extra piece of product data a tenant wants to keep, like warranty months. Managed by staff.
 */
#[Fillable(['machine_name', 'display_name', 'type'])]
class ProductAttribute extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => FieldType::class,
        ];
    }

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attribute_values')->withPivot('value')->withTimestamps();
    }
}

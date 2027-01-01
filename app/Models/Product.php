<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Number;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

#[Fillable([
    'name', 'slug', 'sku', 'barcode', 'description', 'category_id', 'type',
    'price', 'purchase_price', 'tax_rate', 'currency', 'stock_quantity',
])]
class Product extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'currency' => Currency::class,
            'price' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }

    /**
     * Named this way because Eloquent models already use $attributes internally.
     *
     * @return BelongsToMany<ProductAttribute, $this>
     */
    public function productAttributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, 'product_attribute_values')->withPivot('value')->withTimestamps();
    }

    public function grossPrice(): float
    {
        return round((float) $this->price * (1 + (float) $this->tax_rate / 100), 2);
    }

    public function margin(): ?float
    {
        return $this->purchase_price === null ? null : round((float) $this->price - (float) $this->purchase_price, 2);
    }

    public function money(float|string|null $amount): ?string
    {
        return $amount === null ? null : Number::currency((float) $amount, in: $this->currency->value, locale: 'en');
    }
}

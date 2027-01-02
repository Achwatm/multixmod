<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * One line of an order. Name, SKU, price and VAT are copied from the product, so later product changes don't alter it.
 */
#[Fillable([
    'product_id', 'name', 'sku', 'description', 'quantity', 'unit', 'unit_price',
    'discount_percent', 'tax_rate', 'position', 'metadata',
])]
class OrderItem extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'net_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'gross_total' => 'decimal:2',
            'position' => 'integer',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (OrderItem $item) {
            $gross = round((float) $item->quantity * (float) $item->unit_price, 2);
            $discount = round($gross * (float) $item->discount_percent / 100, 2);
            $net = $gross - $discount;
            $tax = round($net * (float) $item->tax_rate / 100, 2);

            $item->forceFill(['discount_amount' => $discount, 'net_total' => $net, 'tax_total' => $tax, 'gross_total' => $net + $tax]);
        });
    }

    public static function fromProduct(Product $product, float $quantity): self
    {
        return new self([
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'quantity' => $quantity,
            'unit' => 'pcs',
            'unit_price' => $product->price,
            'tax_rate' => $product->tax_rate,
        ]);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Quantity without trailing zeros, like 2 or 1.5.
     */
    public function quantityLabel(): string
    {
        return rtrim(rtrim((string) $this->quantity, '0'), '.');
    }
}

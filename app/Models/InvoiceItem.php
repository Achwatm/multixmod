<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * One line of an invoice. The unit price is net; discount, VAT and the totals are worked out on save.
 */
#[Fillable(['product_id', 'name', 'sku', 'quantity', 'unit', 'unit_price', 'discount_percent', 'tax_rate', 'position'])]
class InvoiceItem extends Model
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
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (InvoiceItem $item) {
            $gross = round((float) $item->quantity * (float) $item->unit_price, 2);
            $discount = round($gross * (float) $item->discount_percent / 100, 2);
            $net = $gross - $discount;
            $tax = round($net * (float) $item->tax_rate / 100, 2);

            $item->forceFill(['discount_amount' => $discount, 'net_total' => $net, 'tax_total' => $tax, 'gross_total' => $net + $tax]);
        });
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function quantityLabel(): string
    {
        return rtrim(rtrim((string) $this->quantity, '0'), '.');
    }

    public function rateLabel(): string
    {
        return rtrim(rtrim((string) $this->tax_rate, '0'), '.').'%';
    }
}

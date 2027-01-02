<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * The tenant's own company details and numbering for invoices. There is one row per tenant.
 */
#[Fillable([
    'company_name', 'tax_number', 'street', 'building_number', 'apartment_number', 'postal_code', 'city',
    'country_code', 'email', 'phone', 'bank_name', 'bank_account', 'number_prefix', 'payment_days', 'footer_note',
])]
class InvoiceSetting extends Model
{
    use UsesTenantConnection;

    protected $attributes = [
        'number_prefix' => 'INV',
        'payment_days' => 14,
    ];

    protected function casts(): array
    {
        return [
            'payment_days' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->oldest('id')->first() ?? new static;
    }

    /**
     * An invoice can only be issued once the seller has a name and an address.
     */
    public function isComplete(): bool
    {
        return filled($this->company_name) && filled($this->street) && filled($this->postal_code) && filled($this->city) && filled($this->country_code);
    }

    /**
     * The copy stored on each invoice when it is issued, without empty parts.
     *
     * @return array<string, string>
     */
    public function sellerDetails(): array
    {
        return array_filter([
            'company' => $this->company_name,
            'tax_number' => $this->tax_number,
            'street' => $this->street,
            'building_number' => $this->building_number,
            'apartment_number' => $this->apartment_number,
            'postal_code' => $this->postal_code,
            'city' => $this->city,
            'country_code' => $this->country_code,
            'email' => $this->email,
            'phone' => $this->phone,
            'bank_name' => $this->bank_name,
            'bank_account' => $this->bank_account,
            'footer_note' => $this->footer_note,
        ], fn ($value) => filled($value));
    }
}

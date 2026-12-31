<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Locale;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

#[Fillable([
    'first_name', 'last_name', 'company_name', 'email', 'phone', 'tax_number',
    'street', 'building_number', 'apartment_number', 'postal_code', 'city', 'country_code',
])]
class Client extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<ClientField, $this>
     */
    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(ClientField::class, 'client_field_values')->withPivot('value')->withTimestamps();
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->first_name} {$this->last_name}"));
    }

    public function countryName(): ?string
    {
        return $this->country_code ? Locale::getDisplayRegion("-{$this->country_code}", 'en') : null;
    }

    /**
     * @return list<string>
     */
    public function addressLines(): array
    {
        $street = trim($this->street.' '.$this->building_number.($this->apartment_number ? "/{$this->apartment_number}" : ''));

        return array_values(array_filter([$street, trim("{$this->postal_code} {$this->city}"), $this->countryName()]));
    }
}

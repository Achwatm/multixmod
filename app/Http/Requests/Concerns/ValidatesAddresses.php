<?php

namespace App\Http\Requests\Concerns;

use Closure;
use Locale;

/**
 * Billing and shipping addresses sent as billing[...] and shipping[...], stored on the order as a snapshot.
 */
trait ValidatesAddresses
{
    /** @var list<string> */
    public const ADDRESS_PARTS = ['name', 'company', 'tax_number', 'street', 'building_number', 'apartment_number', 'postal_code', 'city', 'country_code', 'phone'];

    /**
     * @return array<string, mixed>
     */
    protected function addressRules(string $key, bool $required = false): array
    {
        $needed = $required ? 'required' : 'nullable';

        return [
            "{$key}.name" => [$needed, 'string', 'max:150'],
            "{$key}.company" => ['nullable', 'string', 'max:255'],
            "{$key}.tax_number" => ['nullable', 'string', 'max:30'],
            "{$key}.street" => [$needed, 'string', 'max:255'],
            "{$key}.building_number" => ['nullable', 'string', 'max:20'],
            "{$key}.apartment_number" => ['nullable', 'string', 'max:20'],
            "{$key}.postal_code" => [$needed, 'string', 'max:20'],
            "{$key}.city" => [$needed, 'string', 'max:100'],
            "{$key}.country_code" => [$needed, 'string', 'size:2', function (string $attribute, mixed $value, Closure $fail) {
                if (in_array(Locale::getDisplayRegion('-'.mb_strtoupper((string) $value), 'en'), [mb_strtoupper((string) $value), 'Unknown Region'], true)) {
                    $fail('Enter a valid two-letter country code, like GB or PL.');
                }
            }],
            "{$key}.phone" => ['nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function addressAttributes(string $key): array
    {
        return collect(self::ADDRESS_PARTS)->mapWithKeys(fn (string $part) => ["{$key}.{$part}" => str_replace('_', ' ', $part)])->all();
    }

    /**
     * The address as stored, without empty parts; null when nothing was entered.
     *
     * @return array<string, string>|null
     */
    public function address(string $key): ?array
    {
        $address = collect($this->validated($key, []))->only(self::ADDRESS_PARTS)->filter(fn ($value) => filled($value))
            ->map(fn ($value, $part) => $part === 'country_code' ? mb_strtoupper(trim($value)) : trim($value));

        return $address->isEmpty() ? null : $address->all();
    }
}

<?php

namespace App\Enums;

use Illuminate\Support\Carbon;

enum FieldType: string
{
    case Varchar = 'varchar';
    case Text = 'text';
    case Integer = 'integer';
    case Decimal = 'decimal';
    case Boolean = 'bool';
    case Date = 'date';

    public function label(): string
    {
        return match ($this) {
            self::Varchar => 'Short text',
            self::Text => 'Long text',
            self::Integer => 'Whole number',
            self::Decimal => 'Decimal number',
            self::Boolean => 'Yes / no',
            self::Date => 'Date',
        };
    }

    /**
     * Validation rules for a value of this type; the value itself is always optional.
     *
     * @return list<string>
     */
    public function rules(): array
    {
        return match ($this) {
            self::Varchar => ['string', 'max:255'],
            self::Text => ['string', 'max:65000'],
            self::Integer => ['integer', 'between:-2147483648,2147483647'],
            self::Decimal => ['numeric', 'between:-999999999999,999999999999'],
            self::Boolean => ['boolean'],
            self::Date => ['date_format:Y-m-d'],
        };
    }

    public function display(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return match ($this) {
            self::Boolean => $value ? 'Yes' : 'No',
            self::Date => Carbon::parse($value)->format('d M Y'),
            default => $value,
        };
    }
}

<?php

namespace App\Enums;

enum ClientFieldType: string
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
}

<?php

namespace App\Enums;

enum ProductType: string
{
    case Physical = 'physical';
    case Digital = 'digital';
    case Service = 'service';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

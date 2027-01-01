<?php

namespace App\Enums;

enum TicketSource: string
{
    case Web = 'web';
    case Email = 'email';
    case Phone = 'phone';
    case Api = 'api';

    public function label(): string
    {
        return match ($this) {
            self::Api => 'API',
            default => ucfirst($this->value),
        };
    }
}

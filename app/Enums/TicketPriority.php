<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Hours until a new ticket with this priority is due.
     */
    public function slaHours(): int
    {
        return match ($this) {
            self::Low => 168,
            self::Medium => 72,
            self::High => 24,
            self::Urgent => 4,
        };
    }
}

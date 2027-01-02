<?php

namespace App\Enums;

enum OrderStatus: string
{
    /** The cart: items are collected here until the order is placed. */
    case Open = 'open';
    case Placed = 'placed';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Cart',
            default => ucfirst($this->value),
        };
    }

    /**
     * Completed and cancelled orders don't change status any more.
     */
    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled], true);
    }

    /**
     * @return list<self>
     */
    public static function placed(): array
    {
        return array_values(array_filter(self::cases(), fn (self $status) => $status !== self::Open));
    }
}

<?php

namespace App\Enums;

enum BookingStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Quoted = 'quoted';
    case Booked = 'booked';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Flux badge color for this status.
     */
    public function color(): string
    {
        return match ($this) {
            self::New => 'blue',
            self::Contacted => 'yellow',
            self::Quoted => 'purple',
            self::Booked => 'green',
            self::Cancelled => 'red',
        };
    }
}

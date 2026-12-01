<?php

namespace App\Enums;

enum SessionBookingCategory: string
{
    case OneOnOne = '1-on-1';
    case Seminar = 'Seminar';
    case Webinar = 'Webinar';
    case CorporateMind = 'Corporate Mind';
    case Workshop = 'Workshop';
    case Other = 'Other';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

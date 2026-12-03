<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class AppDateTime
{
    public static function timezone(): string
    {
        return (string) config('app.timezone', 'Asia/Kolkata');
    }

    public static function format(?CarbonInterface $date, string $format = 'd M Y, h:i A'): string
    {
        if ($date === null) {
            return '—';
        }

        return $date->copy()->timezone(self::timezone())->format($format);
    }

    public static function date(?CarbonInterface $date): string
    {
        return self::format($date, 'd M Y');
    }

    public static function dateTime(?CarbonInterface $date): string
    {
        return self::format($date, 'd M Y, h:i A');
    }

    public static function now(): Carbon
    {
        return Carbon::now(self::timezone());
    }
}

<?php

namespace App\Enums;

enum Arrival: string
{
    case Car = 'pkw';
    case Van = '9-sitzer';
    case Bus = 'bus';

    public function label(): string
    {
        return match ($this) {
            self::Car => 'PKW',
            self::Van => '9-Sitzer',
            self::Bus => 'Bus',
        };
    }
}

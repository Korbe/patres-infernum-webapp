<?php

namespace App\Enums;

use Carbon\CarbonImmutable;

enum StatisticsPeriod: string
{
    case Today = 'heute';
    case Week = '7-tage';
    case Month = '30-tage';
    case Year = '12-monate';

    public function label(): string
    {
        return match ($this) {
            self::Today => 'Heute',
            self::Week => '7 Tage',
            self::Month => '30 Tage',
            self::Year => '12 Monate',
        };
    }

    public function start(CarbonImmutable $now): CarbonImmutable
    {
        return match ($this) {
            self::Today => $now->startOfDay(),
            self::Week => $now->startOfDay()->subDays(6),
            self::Month => $now->startOfDay()->subDays(29),
            self::Year => $now->startOfMonth()->subMonths(11),
        };
    }

    /** Verschiebt einen Zeitpunkt in den gleich langen Zeitraum davor. */
    public function previous(CarbonImmutable $moment): CarbonImmutable
    {
        return match ($this) {
            self::Today => $moment->subDay(),
            self::Week => $moment->subDays(7),
            self::Month => $moment->subDays(30),
            self::Year => $moment->subMonthsNoOverflow(12),
        };
    }

    /**
     * SQL-Ausdruck, nach dem der Verlauf gruppiert wird. Läuft gleich auf MySQL und SQLite.
     *
     * @return literal-string
     */
    public function bucket(): string
    {
        return match ($this) {
            self::Today => 'substr(created_at, 12, 2)',
            self::Week, self::Month => 'substr(created_at, 1, 10)',
            self::Year => 'substr(created_at, 1, 7)',
        };
    }

    /**
     * @return list<string>
     */
    public function buckets(CarbonImmutable $now): array
    {
        $keys = [];
        $format = match ($this) {
            self::Today => 'H',
            self::Week, self::Month => 'Y-m-d',
            self::Year => 'Y-m',
        };

        for ($at = $this->start($now); $at <= $now;) {
            $keys[] = $at->format($format);
            $at = match ($this) {
                self::Today => $at->addHour(),
                self::Week, self::Month => $at->addDay(),
                self::Year => $at->addMonth(),
            };
        }

        return array_values(array_unique($keys));
    }
}

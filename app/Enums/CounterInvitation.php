<?php

namespace App\Enums;

enum CounterInvitation: string
{
    case Yes = 'ja';
    case No = 'nein';
    case NoRun = 'kein-lauf';

    public function label(): string
    {
        return match ($this) {
            self::Yes => 'Ja',
            self::No => 'Nein',
            self::NoRun => 'Wir haben keinen Lauf',
        };
    }
}

<?php

namespace App\Services\Statistics;

use MaxMind\Db\Reader;
use Throwable;

/**
 * Ermittelt das Land zu einer IP-Adresse aus einer lokalen Datei. Es wird kein fremder Dienst gefragt.
 */
class CountryLookup
{
    public static function path(): string
    {
        return storage_path('app/private/geo/country.mmdb');
    }

    public function available(): bool
    {
        return is_file(static::path());
    }

    public function code(?string $ip): ?string
    {
        if (! $ip || ! $this->available()) {
            return null;
        }

        try {
            $reader = new Reader(static::path());
            $record = $reader->get($ip);
            $reader->close();
        } catch (Throwable $e) {
            report($e);

            return null;
        }

        $code = data_get($record, 'country.iso_code') ?? data_get($record, 'country_code');

        return is_string($code) && preg_match('/^[A-Z]{2}$/', $code) ? $code : null;
    }
}

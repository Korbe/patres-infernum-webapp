<?php

namespace App\Console\Commands;

use App\Services\Statistics\CountryLookup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use MaxMind\Db\Reader;
use Throwable;

class UpdateCountryDatabase extends Command
{
    protected $signature = 'statistics:countries';

    protected $description = 'Lädt die Länder-Datenbank von DB-IP (CC BY 4.0) für die Besucherstatistik';

    public function handle(): int
    {
        foreach ([now(), now()->startOfMonth()->subMonth()] as $month) {
            $url = "https://download.db-ip.com/free/dbip-country-lite-{$month->format('Y-m')}.mmdb.gz";
            $response = Http::timeout(120)->get($url);

            if ($response->successful()) {
                return $this->install($response->body(), $url);
            }
        }

        $this->error('Die Datenbank konnte nicht geladen werden.');

        return self::FAILURE;
    }

    private function install(string $archive, string $url): int
    {
        $path = CountryLookup::path();
        $temporary = $path.'.neu';
        File::ensureDirectoryExists(dirname($path));

        try {
            File::put($temporary, (string) @gzdecode($archive));
            // Erst ersetzen, wenn sich die neue Datei lesen lässt.
            $reader = new Reader($temporary);
            $reader->get('8.8.8.8');
            $reader->close();
        } catch (Throwable $e) {
            File::delete($temporary);
            $this->error("Die Datei von {$url} ist beschädigt: {$e->getMessage()}");

            return self::FAILURE;
        }

        File::move($temporary, $path);
        $this->info('Länder-Datenbank aktualisiert.');

        return self::SUCCESS;
    }
}

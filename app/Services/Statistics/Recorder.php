<?php

namespace App\Services\Statistics;

use DeviceDetector\DeviceDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Zählt Seitenaufrufe ohne Cookies. Gespeichert werden weder IP-Adresse noch vollständige Browserkennung.
 */
class Recorder
{
    public const KEEP_MONTHS = 25;

    public function __construct(private readonly CountryLookup $countries) {}

    public function record(Request $request): void
    {
        $agent = Str::limit((string) $request->userAgent(), 512, '');
        $client = $this->client($agent);

        if ($client === null) {
            return;
        }

        $visitor = $this->visitor((string) $request->ip(), $agent);
        $source = TrafficSource::detect($request);

        // Ein Besuch beginnt beim ersten Aufruf des Tages oder wenn jemand über eine neue Quelle wiederkommt.
        $seen = DB::table('page_views')->where('visitor', $visitor);

        if ($source !== null) {
            $seen->where('source', $source);
        }

        DB::table('page_views')->insert([
            'visitor' => $visitor,
            'path' => Str::limit('/'.ltrim($request->path(), '/'), 191, ''),
            'is_entry' => $seen->doesntExist(),
            'source' => $source,
            'country' => $this->countries->code($request->ip()),
            'language' => $this->language($request),
            ...$client,
            'created_at' => now(),
        ]);

        // Aufräumen nebenbei, damit am Server kein Cronjob nötig ist.
        if (random_int(1, 200) === 1) {
            DB::table('page_views')->where('created_at', '<', now()->subMonths(self::KEEP_MONTHS))->delete();
        }
    }

    /**
     * Der Schlüssel wird täglich neu gewürfelt und der alte überschrieben. Danach lässt sich ein Besucher
     * weder wiedererkennen noch aus der Prüfsumme errechnen.
     */
    private function visitor(string $ip, string $agent): string
    {
        $key = 'statistics-salt';
        $salt = Cache::get($key);

        if (! is_string($salt)) {
            Cache::add($key, bin2hex(random_bytes(32)), now()->endOfDay());
            $salt = (string) Cache::get($key);
        }

        return substr(hash_hmac('sha256', $ip.'|'.$agent, $salt), 0, 32);
    }

    /**
     * @return array{device: string, browser: string|null, os: string|null}|null Null bei Suchmaschinen und anderen Bots
     */
    private function client(string $agent): ?array
    {
        if ($agent === '') {
            return null;
        }

        /** @var array{bot: bool, device: string, browser: string|null, os: string|null} $result */
        $result = Cache::remember('user-agent:'.hash('xxh128', $agent), now()->addDays(30), function () use ($agent): array {
            $detector = new DeviceDetector($agent);
            $detector->parse();

            return [
                'bot' => $detector->isBot() || (bool) preg_match('/headless|lighthouse|curl|wget|python|postman/i', $agent),
                'device' => match (true) {
                    $detector->isSmartphone(), $detector->isPhablet(), $detector->isFeaturePhone() => 'Smartphone',
                    $detector->isTablet() => 'Tablet',
                    $detector->isDesktop() => 'Computer',
                    default => 'Andere',
                },
                'browser' => $this->text($detector->getClient('name')),
                'os' => $this->text($detector->getOs('name')),
            ];
        });

        return $result['bot'] ? null : [
            'device' => $result['device'],
            'browser' => $result['browser'],
            'os' => $result['os'],
        ];
    }

    private function text(mixed $value): ?string
    {
        return is_string($value) && ! in_array($value, ['', DeviceDetector::UNKNOWN], true) ? Str::limit($value, 40, '') : null;
    }

    private function language(Request $request): ?string
    {
        $language = str_replace('_', '-', (string) ($request->getLanguages()[0] ?? ''));

        return preg_match('/^[a-z]{2,3}(-[A-Z]{2})?$/', $language) ? $language : null;
    }
}

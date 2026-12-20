<?php

namespace App\Services\Statistics;

use App\Enums\StatisticsPeriod;
use App\Models\HostedRun;
use App\Models\Post;
use App\Models\RunRegistration;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Wertet die Seitenaufrufe aus. Besucher werden pro Tag gezählt: Wer an zwei Tagen kommt, zählt zweimal.
 */
class Report
{
    private const PAGES = [
        '/' => 'Startseite',
        '/termine' => 'Termine',
        '/mitglieder' => 'Mitglieder',
        '/gallerie' => 'Gallerie',
        '/news' => 'News',
        '/laufanmeldung' => 'Laufanmeldung',
        '/impressum' => 'Impressum',
        '/datenschutz' => 'Datenschutz',
    ];

    private readonly CarbonImmutable $now;

    private readonly CarbonImmutable $from;

    public function __construct(private readonly StatisticsPeriod $period)
    {
        $this->now = CarbonImmutable::now();
        $this->from = $period->start($this->now);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'totals' => $this->totals($this->from, $this->now),
            'previous' => $this->totals($this->period->previous($this->from), $this->period->previous($this->now)),
            'online' => DB::table('page_views')->where('created_at', '>=', $this->now->subMinutes(5))->distinct()->count('visitor'),
            'series' => $this->series(),
            'heatmap' => $this->heatmap(),
            'pages' => $this->withTitles($this->ranking('path', 'count(*)')),
            'entries' => $this->withTitles($this->ranking('path', 'count(*)', fn (Builder $query) => $query->where('is_entry', true))),
            'sources' => $this->ranking('source', 'count(*)', fn (Builder $query) => $query->where('is_entry', true)),
            'countries' => $this->ranking('country'),
            'languages' => $this->ranking('language'),
            'devices' => $this->ranking('device'),
            'browsers' => $this->ranking('browser'),
            'systems' => $this->ranking('os'),
        ];
    }

    private function views(): Builder
    {
        return DB::table('page_views')->whereBetween('created_at', [$this->from, $this->now]);
    }

    /**
     * @return array{views: int, visitors: int, registrations: int}
     */
    private function totals(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $views = DB::table('page_views')->whereBetween('created_at', [$from, $to]);

        return [
            'views' => (clone $views)->count(),
            'visitors' => (clone $views)->distinct()->count('visitor'),
            'registrations' => RunRegistration::query()->whereBetween('created_at', [$from, $to])->count(),
        ];
    }

    /**
     * @return list<array{key: string, views: int, visitors: int}>
     */
    private function series(): array
    {
        $rows = $this->views()
            ->selectRaw($this->period->bucket().' as bucket, count(*) as views, count(distinct visitor) as visitors')
            ->groupBy('bucket')->get()->keyBy('bucket');

        return array_map(fn (string $key) => [
            'key' => $key,
            'views' => (int) ($rows[$key]->views ?? 0),
            'visitors' => (int) ($rows[$key]->visitors ?? 0),
        ], $this->period->buckets($this->now));
    }

    /**
     * Aufrufe je Wochentag (Montag zuerst) und Stunde.
     *
     * @return list<list<int>>
     */
    private function heatmap(): array
    {
        $grid = array_fill(0, 7, array_fill(0, 24, 0));
        $rows = $this->views()
            ->selectRaw('substr(created_at, 1, 10) as day, substr(created_at, 12, 2) as hour, count(*) as views')
            ->groupBy('day', 'hour')->get();

        foreach ($rows as $row) {
            $grid[CarbonImmutable::parse($row->day)->dayOfWeekIso - 1][(int) $row->hour] += (int) $row->views;
        }

        return array_map(array_values(...), array_values($grid));
    }

    /**
     * Die zehn häufigsten Werte, der Rest steht in „rest“. Ein leerer Schlüssel heißt unbekannt.
     *
     * @param  literal-string  $column
     * @param  literal-string  $measure
     * @param  (callable(Builder): Builder)|null  $filter
     * @return array{items: list<array{key: string|null, label: string|null, value: int}>, rest: int}
     */
    private function ranking(string $column, string $measure = 'count(distinct visitor)', ?callable $filter = null): array
    {
        $query = $filter ? $filter($this->views()) : $this->views();
        $rows = $query->selectRaw($column.' as name, '.$measure.' as total')->groupBy($column)
            ->orderByDesc('total')->orderBy('name')->get();

        return [
            'items' => array_values($rows->take(10)->map(fn (object $row) => [
                'key' => $row->name,
                'label' => null,
                'value' => (int) $row->total,
            ])->all()),
            'rest' => (int) $rows->skip(10)->sum('total'),
        ];
    }

    /**
     * @param  array{items: list<array{key: string|null, label: string|null, value: int}>, rest: int}  $ranking
     * @return array{items: list<array{key: string|null, label: string|null, value: int}>, rest: int}
     */
    private function withTitles(array $ranking): array
    {
        $slugs = fn (string $prefix) => array_values(array_filter(array_map(
            fn (array $item) => preg_match("#^/{$prefix}/([^/]+)#", (string) $item['key'], $match) ? $match[1] : null,
            $ranking['items'],
        )));
        $posts = Post::query()->whereIn('slug', $slugs('news'))->pluck('title', 'slug');
        $runs = HostedRun::query()->whereIn('slug', $slugs('laufanmeldung'))->pluck('title', 'slug');

        foreach ($ranking['items'] as $index => $item) {
            $path = (string) $item['key'];
            $parts = explode('/', trim($path, '/'));
            $title = match ($parts[0]) {
                'news' => $posts[$parts[1] ?? ''] ?? null,
                'laufanmeldung' => $runs[$parts[1] ?? ''] ?? null,
                default => null,
            };

            $ranking['items'][$index]['label'] = self::PAGES[$path] ?? match (true) {
                $title === null => $path,
                $parts[0] === 'news' => "News: {$title}",
                ($parts[2] ?? null) === 'danke' => "Anmeldung abgeschickt: {$title}",
                default => "Anmeldung: {$title}",
            };
        }

        return $ranking;
    }
}

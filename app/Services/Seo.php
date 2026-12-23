<?php

namespace App\Services;

use App\Enums\EventType;
use App\Models\Event;
use App\Models\HostedRun;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Titel, Beschreibung, Vorschau für Facebook & Co. und schema.org-Daten je Seite.
 *
 * Geht als Prop "head" an Inertia: Der Server schreibt die Tags direkt ins HTML, damit
 * Suchmaschinen sie auch ohne JavaScript sehen, der Browser tauscht sie beim Seitenwechsel aus.
 */
class Seo
{
    public const PLACE = 'Feldkirchen in Kärnten';

    public const TAGLINE = 'Krampusgruppe aus '.self::PLACE;

    /**
     * @return list<string>
     */
    public function head(Request $request): array
    {
        $page = $this->page($request);

        if ($page === null) {
            return [$this->meta('robots', 'noindex, nofollow')];
        }

        $title = $this->documentTitle($page['title']);
        // Aus dem Pfad gebaut, damit auch /index.php/... auf die normale Adresse verweist.
        $url = $page['canonical'] ?? url($request->path());
        $image = $page['image'] ?? asset('images/og.jpg');

        $tags = [
            '<title data-inertia="title">'.e($page['title'] ?? '').'</title>',
            $this->meta('description', $page['description']),
            '<link data-inertia="canonical" rel="canonical" href="'.e($url).'">',
            $this->property('og:type', $page['type'] ?? 'website'),
            $this->property('og:site_name', $this->name()),
            $this->property('og:locale', 'de_AT'),
            $this->property('og:title', $title),
            $this->property('og:description', $page['description']),
            $this->property('og:url', $url),
            $this->property('og:image', $image),
            $this->meta('twitter:card', 'summary_large_image'),
        ];

        if (isset($page['robots'])) {
            $tags[] = $this->meta('robots', $page['robots']);
        }

        $graph = [$this->organization(), ...($page['schema'] ?? [])];
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
        $tags[] = '<script data-inertia="schema" type="application/ld+json">'.$json.'</script>';

        return $tags;
    }

    /**
     * Für den ersten Aufruf: dieselben Tags, der Titel aber schon mit Vereinsnamen,
     * so wie ihn der Browser später selbst zusammensetzt (siehe app.ts).
     *
     * @param  list<string>  $head
     */
    public function document(array $head): string
    {
        $html = implode("\n", $head);

        $html = preg_replace_callback(
            '#<title data-inertia="title">(.*?)</title>#s',
            fn (array $m) => '<title data-inertia="title">'.e($this->documentTitle(html_entity_decode($m[1], ENT_QUOTES))).'</title>',
            $html,
        ) ?? $html;

        return str_contains($html, '<title') ? $html : '<title>'.e($this->name()).'</title>'."\n".$html;
    }

    public function documentTitle(?string $title): string
    {
        return $title ? "{$title} - {$this->name()}" : $this->name();
    }

    /**
     * @return array{title: ?string, description: string, canonical?: ?string, type?: string, image?: ?string, robots?: string, schema?: list<array<string, mixed>>}|null
     */
    private function page(Request $request): ?array
    {
        return match ($request->route()?->getName()) {
            'home' => [
                'title' => self::TAGLINE,
                'description' => 'Patres Infernum ist eine Krampusgruppe aus '.self::PLACE.'. Termine unserer Krampus- und Perchtenläufe, News, Fotos und die Anmeldung zu unserem eigenen Lauf.',
                'schema' => [
                    $this->website(),
                    ...$this->events(Event::query()->upcoming()->orderBy('starts_on')->limit(6)->get()),
                ],
            ],
            'events' => [
                'title' => 'Termine',
                'description' => 'Krampus- und Perchtenläufe und Ausstellungen der Saison: Hier trefft ihr Patres Infernum, die Krampusgruppe aus '.self::PLACE.'.',
                'schema' => $this->events(Event::query()->upcoming()->orderBy('starts_on')->get()),
            ],
            'members' => [
                'title' => 'Mitglieder',
                'description' => 'Die Mitglieder von Patres Infernum, der Krampusgruppe aus '.self::PLACE.'.',
            ],
            'gallery' => [
                'title' => 'Galerie',
                'description' => 'Fotos von Patres Infernum bei Krampus- und Perchtenläufen, Ausstellungen und hinter den Kulissen.',
            ],
            'news.index' => [
                'title' => 'News',
                'description' => 'Neuigkeiten von Patres Infernum, der Krampusgruppe aus '.self::PLACE.'.',
                'canonical' => $request->integer('page') > 1 ? route('news.index', ['page' => $request->integer('page')]) : null,
            ],
            'news.show' => $this->post($request->route('post')),
            'registration.current', 'registration.show' => $this->registration($request->route('run') ?? HostedRun::current()),
            'registration.thanks' => [
                'title' => 'Danke für eure Anmeldung',
                'description' => 'Eure Anmeldung ist bei uns angekommen.',
                'robots' => 'noindex',
            ],
            'imprint' => [
                'title' => 'Impressum',
                'description' => 'Impressum von Patres Infernum, Krampusgruppe aus '.self::PLACE.'.',
            ],
            'privacy' => [
                'title' => 'Datenschutz',
                'description' => 'Wie Patres Infernum auf dieser Webseite mit deinen Daten umgeht.',
            ],
            default => null,
        };
    }

    /**
     * @return array{title: string, description: string, type: string, image: ?string, schema: list<array<string, mixed>>}|null
     */
    private function post(mixed $post): ?array
    {
        if (! $post instanceof Post) {
            return null;
        }

        $text = Str::squish(strip_tags((string) $post->body));
        $image = $post->image_url ? url($post->image_url) : null;

        return [
            'title' => $post->title,
            'description' => $text !== '' ? Str::limit($text, 155) : "{$post->title}: News von Patres Infernum.",
            'type' => 'article',
            'image' => $image,
            'schema' => [array_filter([
                '@type' => 'NewsArticle',
                'headline' => Str::limit($post->title, 110),
                'datePublished' => $post->published_at?->toIso8601String(),
                'dateModified' => $post->updated_at?->toIso8601String(),
                'image' => $image ?? asset('images/og.jpg'),
                'author' => ['@id' => $this->organizationId()],
                'publisher' => ['@id' => $this->organizationId()],
                'mainEntityOfPage' => route('news.show', $post),
            ])],
        ];
    }

    /**
     * @return array{title: string, description: string, canonical?: string, schema?: list<array<string, mixed>>}
     */
    private function registration(mixed $run): array
    {
        if (! $run instanceof HostedRun) {
            return [
                'title' => 'Laufanmeldung',
                'description' => 'Anmeldung für Krampus- und Perchtengruppen zum Lauf von Patres Infernum.',
            ];
        }

        $date = $run->takes_place_at->settings(['locale' => 'de_AT'])->isoFormat('D. MMMM YYYY');

        return [
            'title' => "Anmeldung {$run->title}",
            'description' => "Meldet eure Krampus- oder Perchtengruppe zur {$run->title} am {$date} in {$run->location} an.",
            'canonical' => route('registration.show', $run),
            'schema' => [$this->hostedRun($run)],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function organization(): array
    {
        $club = config('club');
        [$postalCode, $locality] = array_pad(explode(' ', (string) $club['city'], 2), 2, '');

        return array_filter([
            '@type' => 'Organization',
            '@id' => $this->organizationId(),
            'name' => $club['name'],
            'description' => self::TAGLINE.', gegründet 2018.',
            'url' => url('/'),
            'logo' => asset('images/logo.webp'),
            'image' => asset('images/og.jpg'),
            'foundingDate' => '2018',
            'email' => $club['email'],
            'telephone' => isset($club['phones'][0]) ? preg_replace(['/\s+/', '/^0/'], ['', '+43'], $club['phones'][0]) : null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $club['street'],
                'postalCode' => $postalCode,
                'addressLocality' => $locality,
                'addressCountry' => 'AT',
            ],
            'location' => [
                '@type' => 'Place',
                'name' => self::PLACE,
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => self::PLACE, 'addressRegion' => 'Kärnten', 'addressCountry' => 'AT'],
            ],
            'knowsAbout' => ['Krampus', 'Perchten', 'Krampuslauf', 'Brauchtum'],
            'identifier' => $club['zvr'] ? ['@type' => 'PropertyValue', 'propertyID' => 'ZVR', 'value' => $club['zvr']] : null,
            'sameAs' => array_values(array_filter([$club['facebook'], $club['instagram']])),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/').'#webseite',
            'name' => $this->name(),
            'url' => url('/'),
            'inLanguage' => 'de-AT',
            'publisher' => ['@id' => $this->organizationId()],
        ];
    }

    /**
     * @param  Collection<int, Event>  $events
     * @return list<array<string, mixed>>
     */
    private function events(Collection $events): array
    {
        return array_values($events->map(function (Event $event) {
            $start = $event->starts_at
                ? $event->starts_on->copy()->setTimeFromTimeString($event->starts_at)->toIso8601String()
                : $event->starts_on->toDateString();
            $place = $event->location ?: $event->title;

            return array_filter([
                '@type' => 'Event',
                'name' => match (true) {
                    $event->is_own => $event->title,
                    $event->type === EventType::Exhibition => "Ausstellung {$event->title}",
                    default => "Krampuslauf {$event->title}",
                },
                'description' => $event->description ?: null,
                'image' => asset('images/og.jpg'),
                'startDate' => $start,
                'endDate' => $event->ends_on?->toDateString(),
                'eventStatus' => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'location' => ['@type' => 'Place', 'name' => $place, 'address' => $place],
                'performer' => ['@id' => $this->organizationId()],
                'organizer' => $event->is_own ? ['@id' => $this->organizationId()] : null,
            ]);
        })->all());
    }

    /**
     * @return array<string, mixed>
     */
    private function hostedRun(HostedRun $run): array
    {
        return [
            '@type' => 'Event',
            'name' => $run->title,
            'description' => Str::limit(Str::squish($run->intro), 300),
            'image' => asset('images/og.jpg'),
            'startDate' => $run->takes_place_at->toIso8601String(),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => ['@type' => 'Place', 'name' => $run->location, 'address' => $run->location],
            'organizer' => ['@id' => $this->organizationId()],
            'performer' => ['@id' => $this->organizationId()],
            'url' => route('registration.show', $run),
        ];
    }

    private function organizationId(): string
    {
        return url('/').'#verein';
    }

    private function name(): string
    {
        return (string) config('app.name');
    }

    private function meta(string $name, string $content): string
    {
        return '<meta data-inertia="'.e($name).'" name="'.e($name).'" content="'.e($content).'">';
    }

    private function property(string $property, string $content): string
    {
        return '<meta data-inertia="'.e($property).'" property="'.e($property).'" content="'.e($content).'">';
    }
}

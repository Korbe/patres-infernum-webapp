{{-- llms.txt: Kurzinfo über den Verein für KI-Assistenten, als Markdown. Reiner Text, daher {!! !!}. --}}
# {!! $club['name'] !!}

> {!! $tagline !!} (Österreich), gegründet 2018. Wir sind bei Krampus- und Perchtenläufen in Kärnten und darüber hinaus unterwegs, zeigen unsere Masken und Felle bei Ausstellungen und veranstalten einen eigenen Lauf{!! $run ? ': die '.$run->title : '' !!}.

- Ort: Feldkirchen in Kärnten
- Gegründet: Jänner 2018
- Seit 2019 mit eigener Kindergruppe: Patres Infernum Kids
- Seit 2022 Partner von Lautstark gegen Krebs Österreich
- Obmann: {!! $club['chair'] !!}
@if ($club['zvr'])
- ZVR-Zahl: {!! $club['zvr'] !!}
@endif
- E-Mail: {!! $club['email'] !!}
- Telefon: {!! implode(' oder ', $club['phones']) !!}
- Facebook: {!! $club['facebook'] !!}
- Instagram: {!! $club['instagram'] !!}

## Seiten

- [Startseite]({!! route('home') !!}): Überblick, nächste Termine, Geschichte des Vereins
- [Termine]({!! route('events') !!}): Krampus- und Perchtenläufe und Ausstellungen der Saison
- [Mitglieder]({!! route('members') !!}): die Mitglieder der Gruppe
- [Galerie]({!! route('gallery') !!}): Fotos von Läufen und Ausstellungen
- [News]({!! route('news.index') !!}): Neuigkeiten aus dem Verein
- [Laufanmeldung]({!! route('registration.current') !!}): Anmeldung für Krampus- und Perchtengruppen zu unserem eigenen Lauf
- [Impressum]({!! route('imprint') !!})
- [Datenschutz]({!! route('privacy') !!})

## Nächste Termine

@forelse ($events as $event)
- {!! $event->starts_on->locale('de_AT')->isoFormat('dd., D. MMMM YYYY') !!}{!! $event->starts_at ? ', '.substr($event->starts_at, 0, 5).' Uhr' : '' !!}: {!! $event->title !!}{!! $event->type === \App\Enums\EventType::Exhibition ? ' (Ausstellung)' : ' (Lauf)' !!}@if ($event->location), {!! $event->location !!}@endif

@empty
Zurzeit sind keine Termine eingetragen. Die Termine der nächsten Saison folgen.
@endforelse
@if ($run)

## Unser eigener Lauf: {!! $run->title !!}

- Wann: {!! $run->takes_place_at->locale('de_AT')->isoFormat('dddd, D. MMMM YYYY, HH:mm') !!} Uhr
- Wo: {!! $run->location !!}
- Anmeldung für Gruppen: {!! $run->is_open ? 'offen bis '.$run->registration_deadline->locale('de_AT')->isoFormat('D. MMMM YYYY') : 'geschlossen' !!}
- Infos und Anmeldung: {!! route('registration.show', $run) !!}
@endif
@if ($posts->isNotEmpty())

## Neueste News

@foreach ($posts as $post)
- [{!! $post->title !!}]({!! route('news.show', $post) !!}) ({!! $post->published_at?->locale('de_AT')->isoFormat('D. MMMM YYYY') !!})
@endforeach
@endif

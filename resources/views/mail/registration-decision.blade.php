<x-mail::message>
@if ($accepted)
# Ihr seid dabei!

Hallo {{ $registration->chair_name }},

**{{ $registration->club_name }}** hat einen fixen Startplatz bei **{{ $registration->hostedRun->title }}**.

<x-mail::details :rows="[
    'Wann' => $registration->hostedRun->takes_place_at->format('d.m.Y, H:i').' Uhr',
    'Wo' => $registration->hostedRun->location,
]" />

Alle Eckdaten zum Ablauf findet ihr auf unserer Seite.

<x-mail::button :url="route('registration.show', $registration->hostedRun)">
Infos zum Lauf
</x-mail::button>
@else
# Leider kein Startplatz

Hallo {{ $registration->chair_name }},

danke für die Anmeldung von **{{ $registration->club_name }}** zu **{{ $registration->hostedRun->title }}**. Wir hatten mehr Anmeldungen als Plätze und können euch diesmal leider nicht aufnehmen.
@endif

@if ($note)
<x-mail::panel>
**Nachricht von uns**<br>
{!! nl2br(e($note)) !!}
</x-mail::panel>
@endif

Mit teuflischen Grüßen<br>
{{ config('club.name') }}
</x-mail::message>

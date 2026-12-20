<x-mail::message>
# Eure Anmeldung ist da

Hallo {{ $registration->chair_name }},

wir haben die Anmeldung von **{{ $registration->club_name }}** für **{{ $registration->hostedRun->title }}** am {{ $registration->hostedRun->takes_place_at->format('d.m.Y') }} erhalten.

**Das ist noch keine fixe Zusage.** Wir bekommen mehr Anmeldungen, als wir Startplätze haben. Sobald wir entschieden haben, melden wir uns per E-Mail bei euch.

Bei Fragen antwortet einfach auf diese Nachricht.

Mit teuflischen Grüßen<br>
{{ config('club.name') }}
</x-mail::message>

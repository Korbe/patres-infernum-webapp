<x-mail::message>
# Neue Laufanmeldung

**{{ $registration->club_name }}** hat sich für **{{ $registration->hostedRun->title }}** angemeldet.

<x-mail::details :rows="[
    'Obfrau / Obmann' => $registration->chair_name,
    'Telefon' => $registration->phone,
    'E-Mail' => $registration->email,
    'Teilnehmer' => $registration->participants_count,
    'Davon Läufer' => $registration->runners_count,
    'Anreise' => $registration->arrival->label(),
    'Gegeneinladung' => $registration->counter_invitation->label(),
]" />

Teilnehmerliste und Unterschrift findest du aus Datenschutzgründen nur im Adminbereich.

<x-mail::button :url="route('admin.registrations.show', $registration)">
Anmeldung ansehen
</x-mail::button>
</x-mail::message>

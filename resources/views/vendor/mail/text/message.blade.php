<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ config('app.name') }}
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
{{ config('club.name') }}, Obmann {{ config('club.chair') }}
{{ config('club.street') }}, {{ config('club.city') }}
{{ config('club.phones.0') }} oder {{ config('club.phones.1') }}
{{ config('app.url') }}
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>

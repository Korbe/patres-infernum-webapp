@props(['rows'])
@foreach ($rows as $label => $value)
{{ $label }}: {{ Str::squish((string) $value) }}
@endforeach

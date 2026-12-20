{{-- Reines HTML ohne Leerzeilen, damit Markdown die Werte nicht umformt. --}}
@props(['rows'])
<table class="details" width="100%" cellpadding="0" cellspacing="0" role="presentation">
@foreach ($rows as $label => $value)
<tr>
<td class="details-label" width="38%" valign="top">{{ $label }}</td>
<td class="details-value" valign="top">{{ Str::squish((string) $value) }}</td>
</tr>
@endforeach
</table>

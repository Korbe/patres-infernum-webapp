@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}">
<img src="{{ asset('images/mail-logo.jpg') }}" class="logo" width="200" height="197" alt="{{ trim($slot) }}">
</a>
</td>
</tr>

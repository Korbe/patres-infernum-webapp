import type { ClubEvent } from '@/types';

const TIME_ZONE = 'Europe/Vienna';

export function formatNumber(value: number, digits = 0): string {
    return new Intl.NumberFormat('de-DE', {
        maximumFractionDigits: digits,
    }).format(value);
}

/** Reines Datum (YYYY-MM-DD) ohne Zeitzonen-Verschiebung lesen. */
function parseDay(day: string): Date {
    const [y, m, d] = day.slice(0, 10).split('-').map(Number);

    return new Date(y, m - 1, d);
}

export function formatDay(
    day: string,
    options: Intl.DateTimeFormatOptions = {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    },
): string {
    return new Intl.DateTimeFormat('de-AT', options).format(parseDay(day));
}

export function dayParts(day: string) {
    return {
        day: formatDay(day, { day: '2-digit' }),
        month: formatDay(day, { month: 'long' }),
        weekday: formatDay(day, { weekday: 'long' }),
        year: day.slice(0, 4),
    };
}

export function formatEventDate(
    event: Pick<ClubEvent, 'starts_on' | 'ends_on'>,
): string {
    return event.ends_on && event.ends_on !== event.starts_on
        ? `${formatDay(event.starts_on)} – ${formatDay(event.ends_on)}`
        : formatDay(event.starts_on);
}

export function formatDateTime(
    iso: string,
    options: Intl.DateTimeFormatOptions = { dateStyle: 'long' },
): string {
    return new Intl.DateTimeFormat('de-AT', {
        ...options,
        timeZone: TIME_ZONE,
    }).format(new Date(iso));
}

export function formatTime(iso: string): string {
    return formatDateTime(iso, { hour: '2-digit', minute: '2-digit' });
}

/** ISO-Zeitpunkt in den Wert eines datetime-local-Felds (Wiener Zeit) umwandeln. */
export function toDateTimeInput(iso: string | null | undefined): string {
    if (!iso) {
        return '';
    }

    return new Intl.DateTimeFormat('sv-SE', {
        timeZone: TIME_ZONE,
        dateStyle: 'short',
        timeStyle: 'short',
    })
        .format(new Date(iso))
        .replace(' ', 'T');
}

/** Mehrzeiligen Text in nicht leere Zeilen zerlegen. */
export function lines(text: string): string[] {
    return text
        .split(/\r?\n/)
        .map((line) => line.trim())
        .filter(Boolean);
}

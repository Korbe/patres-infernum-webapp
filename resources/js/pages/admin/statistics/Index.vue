<script setup lang="ts">
import { Link, usePoll } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import HourGrid from '@/components/statistics/HourGrid.vue';
import RankingList from '@/components/statistics/RankingList.vue';
import TrendChart from '@/components/statistics/TrendChart.vue';
import { formatNumber } from '@/lib/format';
import { statistics } from '@/routes/admin';
import type { StatisticsReport, StatisticsTotals } from '@/types/statistics';

const props = defineProps<{
    period: string;
    periods: { value: string; label: string }[];
    countriesAvailable: boolean;
    report: StatisticsReport;
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Statistik', href: statistics() }] },
});

usePoll(60_000, { only: ['report'] });

const regions = new Intl.DisplayNames('de', { type: 'region' });
const languages = new Intl.DisplayNames('de', { type: 'language' });

function perVisitor({ views, visitors }: StatisticsTotals) {
    return visitors ? views / visitors : 0;
}

/** Veränderung zum Zeitraum davor, ohne Vergleichswert leer. */
function change(now: number, before: number) {
    if (!before) {
        return '';
    }

    const percent = Math.round(((now - before) / before) * 100);

    return percent === 0
        ? 'gleich wie davor'
        : `${percent > 0 ? '▲' : '▼'} ${formatNumber(Math.abs(percent))} % zu davor`;
}

const tiles = computed(() => {
    const { totals, previous } = props.report;

    return [
        {
            label: 'Aufrufe',
            value: formatNumber(totals.views),
            change: change(totals.views, previous.views),
        },
        {
            label: 'Besucher',
            value: formatNumber(totals.visitors),
            change: change(totals.visitors, previous.visitors),
        },
        {
            label: 'Seiten pro Besucher',
            value: formatNumber(perVisitor(totals), 1),
            change: change(perVisitor(totals), perVisitor(previous)),
        },
        {
            label: 'Laufanmeldungen',
            value: formatNumber(totals.registrations),
            change: change(totals.registrations, previous.registrations),
        },
    ];
});
</script>

<template>
    <AdminPage
        title="Statistik"
        description="Besuche auf eurer Webseite. Suchmaschinen und eingeloggte Admins werden nicht mitgezählt."
    >
        <div class="flex flex-wrap items-center justify-between gap-4">
            <nav
                aria-label="Zeitraum"
                class="flex flex-wrap gap-1 rounded-lg border p-1"
            >
                <Link
                    v-for="item in periods"
                    :key="item.value"
                    :href="statistics({ query: { zeitraum: item.value } })"
                    preserve-scroll
                    preserve-state
                    class="rounded-md px-3 py-1.5 text-sm focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    :class="
                        item.value === period
                            ? 'bg-primary font-medium text-primary-foreground'
                            : 'hover:bg-accent'
                    "
                    :aria-current="item.value === period ? 'true' : undefined"
                    >{{ item.label }}</Link
                >
            </nav>
            <p class="text-sm">
                <strong>{{ formatNumber(report.online) }}</strong>
                <span class="text-muted-foreground">
                    Besucher in den letzten 5 Minuten</span
                >
            </p>
        </div>

        <dl
            class="mt-6 grid grid-cols-2 gap-px overflow-hidden rounded-lg border bg-border lg:grid-cols-4"
        >
            <div
                v-for="tile in tiles"
                :key="tile.label"
                class="flex flex-col bg-background p-5"
            >
                <dt class="text-sm text-muted-foreground">{{ tile.label }}</dt>
                <dd class="mt-1 text-3xl font-semibold">{{ tile.value }}</dd>
                <dd class="mt-1 min-h-5 text-sm text-muted-foreground">
                    {{ tile.change }}
                </dd>
            </div>
        </dl>

        <TrendChart class="mt-10" :points="report.series" />

        <div class="mt-12 grid gap-12 md:grid-cols-2">
            <RankingList
                title="Woher sie kommen"
                unit="Besuche"
                unknown="Direkt aufgerufen"
                :ranking="report.sources"
            />
            <RankingList
                title="Meistbesuchte Seiten"
                unit="Aufrufe"
                :ranking="report.pages"
            />
            <RankingList
                title="Geräte"
                unit="Besucher"
                :ranking="report.devices"
            />
            <RankingList
                v-if="countriesAvailable"
                title="Länder"
                unit="Besucher"
                :ranking="report.countries"
                :format="(code) => regions.of(code) ?? code"
            >
                <p class="mt-3 text-sm text-muted-foreground">
                    <a
                        href="https://db-ip.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="underline"
                        >IP Geolocation by DB-IP</a
                    >
                </p>
            </RankingList>
            <RankingList
                title="Einstiegsseiten"
                unit="Besuche"
                :ranking="report.entries"
            />
            <RankingList
                title="Sprachen"
                unit="Besucher"
                :ranking="report.languages"
                :format="(code) => languages.of(code) ?? code"
            />
            <RankingList
                title="Browser"
                unit="Besucher"
                :ranking="report.browsers"
            />
            <RankingList
                title="Betriebssysteme"
                unit="Besucher"
                :ranking="report.systems"
            />
        </div>

        <HourGrid class="mt-12" :grid="report.heatmap" />

        <p class="mt-10 max-w-2xl text-sm text-muted-foreground">
            Besucher werden pro Tag gezählt: Wer an zwei Tagen kommt, zählt
            zweimal. „Davor“ ist der gleich lange Zeitraum direkt vorher.
        </p>
    </AdminPage>
</template>

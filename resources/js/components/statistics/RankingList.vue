<script setup lang="ts">
import { computed } from 'vue';
import { formatNumber } from '@/lib/format';
import type { Ranking } from '@/types/statistics';

const props = withDefaults(
    defineProps<{
        title: string;
        unit: string;
        ranking: Ranking;
        /** Macht aus dem gespeicherten Wert einen lesbaren Namen. */
        format?: (key: string) => string;
        unknown?: string;
    }>(),
    { format: (key: string) => key, unknown: 'Unbekannt' },
);

const rows = computed(() => {
    const { items, rest } = props.ranking;
    const list = items.map(({ key, label, value }) => ({
        key: key ?? '',
        label: label ?? (key === null ? props.unknown : props.format(key)),
        value,
    }));

    if (rest > 0) {
        list.push({ key: '__rest', label: 'Weitere', value: rest });
    }

    const total = list.reduce((sum, { value }) => sum + value, 0);
    const max = Math.max(1, ...list.map(({ value }) => value));

    return list.map((row) => ({
        ...row,
        width: (row.value / max) * 100,
        share: Math.round((row.value / Math.max(1, total)) * 100),
    }));
});
</script>

<template>
    <section>
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-lg font-semibold">{{ title }}</h2>
            <span class="text-sm text-muted-foreground">{{ unit }}</span>
        </div>
        <ul v-if="rows.length" class="mt-3 space-y-3">
            <li
                v-for="row in rows"
                :key="row.key"
                class="group"
                :title="`${row.label}: ${formatNumber(row.value)} (${row.share} %)`"
            >
                <div class="flex justify-between gap-4 text-sm">
                    <span class="min-w-0 truncate">{{ row.label }}</span>
                    <span class="shrink-0 font-medium tabular-nums"
                        >{{ formatNumber(row.value)
                        }}<span class="sr-only">
                            ({{ row.share }} %)</span
                        ></span
                    >
                </div>
                <div class="mt-1 h-2" aria-hidden="true">
                    <div
                        class="h-full min-w-1 rounded-r-sm bg-chart-1 group-hover:brightness-125"
                        :style="{ width: `${row.width}%` }"
                    />
                </div>
            </li>
        </ul>
        <p v-else class="mt-3 text-sm text-muted-foreground">
            Noch keine Daten in diesem Zeitraum.
        </p>
        <slot />
    </section>
</template>

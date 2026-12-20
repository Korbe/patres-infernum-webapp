<script setup lang="ts">
import { computed } from 'vue';
import { formatNumber } from '@/lib/format';

const props = defineProps<{ grid: number[][] }>();

const days = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];
const hours = Array.from({ length: 24 }, (_, hour) => hour);
const max = computed(() => Math.max(1, ...props.grid.flat()));

function color(value: number) {
    return value
        ? `color-mix(in oklab, var(--chart-1) ${Math.round(20 + (value / max.value) * 80)}%, var(--muted))`
        : 'var(--muted)';
}

function text(day: number, hour: number) {
    return `${days[day]}, ${hour} bis ${hour + 1} Uhr: ${formatNumber(props.grid[day][hour])} Aufrufe`;
}
</script>

<template>
    <section>
        <div class="flex flex-wrap items-baseline justify-between gap-x-4">
            <h2 class="text-lg font-semibold">Wann die Leute kommen</h2>
            <div
                class="flex items-center gap-2 text-sm text-muted-foreground"
                aria-hidden="true"
            >
                0
                <span
                    class="h-2 w-20 rounded-sm bg-linear-to-r from-muted to-chart-1"
                />
                {{ formatNumber(max) }} Aufrufe
            </div>
        </div>
        <div class="mt-3 overflow-x-auto">
            <table
                class="w-full min-w-160 table-fixed border-separate border-spacing-0.5 text-sm"
            >
                <caption class="sr-only">
                    Aufrufe nach Wochentag und Uhrzeit
                </caption>
                <thead>
                    <tr>
                        <th class="w-8"><span class="sr-only">Tag</span></th>
                        <th
                            v-for="hour in hours"
                            :key="hour"
                            scope="col"
                            class="pb-1 text-left text-xs font-normal text-muted-foreground tabular-nums"
                        >
                            <span :class="hour % 3 ? 'sr-only' : ''">{{
                                hour
                            }}</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, day) in grid" :key="day">
                        <th
                            scope="row"
                            class="text-left font-normal text-muted-foreground"
                        >
                            {{ days[day] }}
                        </th>
                        <td
                            v-for="(value, hour) in row"
                            :key="hour"
                            class="h-6 rounded-xs p-0 hover:outline-2 hover:outline-foreground"
                            :style="{ background: color(value) }"
                            :title="text(day, hour)"
                        >
                            <span class="sr-only">{{ value }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>

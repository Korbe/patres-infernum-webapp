<script setup lang="ts">
import {
    computed,
    onBeforeUnmount,
    onMounted,
    ref,
    useTemplateRef,
    watch,
} from 'vue';
import { formatDay, formatNumber } from '@/lib/format';
import type { SeriesPoint } from '@/types/statistics';

const props = defineProps<{ points: SeriesPoint[] }>();

const HEIGHT = 260;
const PAD = { top: 12, right: 14, bottom: 28, left: 44 };
const BOTTOM = HEIGHT - PAD.bottom;
const lines = [
    { key: 'views', label: 'Aufrufe', color: 'var(--chart-1)' },
    { key: 'visitors', label: 'Besucher', color: 'var(--chart-2)' },
] as const;

const box = useTemplateRef<HTMLElement>('box');
const width = ref(800);
const active = ref<number | null>(null);
let observer: ResizeObserver | undefined;

onMounted(() => {
    if (box.value) {
        observer = new ResizeObserver(([entry]) => {
            width.value = Math.max(240, entry.contentRect.width);
        });
        observer.observe(box.value);
    }
});
onBeforeUnmount(() => observer?.disconnect());
// Sofort zurücksetzen, sonst zeigt die Markierung kurz auf einen Punkt, den es nicht mehr gibt.
watch(
    () => props.points.length,
    () => (active.value = null),
    { flush: 'sync' },
);

/** Runde Achsenwerte, immer ganze Zahlen. */
const ticks = computed(() => {
    const max = Math.max(4, ...props.points.map(({ views }) => views));
    const raw = max / 4;
    const power = 10 ** Math.floor(Math.log10(raw));
    const step = Math.ceil(
        [1, 2, 2.5, 5, 10].map((n) => n * power).find((n) => n >= raw) ?? raw,
    );

    return Array.from(
        { length: Math.ceil(max / step) + 1 },
        (_, index) => index * step,
    );
});

const inner = computed(() => width.value - PAD.left - PAD.right);

function x(index: number) {
    return props.points.length < 2
        ? PAD.left + inner.value / 2
        : PAD.left + (inner.value * index) / (props.points.length - 1);
}

function y(value: number) {
    const top = ticks.value[ticks.value.length - 1];

    return BOTTOM - ((BOTTOM - PAD.top) * value) / top;
}

function path(key: 'views' | 'visitors') {
    return props.points
        .map(
            (point, index) =>
                `${index ? 'L' : 'M'}${x(index)},${y(point[key])}`,
        )
        .join('');
}

const area = computed(() =>
    props.points.length > 1
        ? `${path('views')}L${x(props.points.length - 1)},${BOTTOM}L${x(0)},${BOTTOM}Z`
        : '',
);

/** Schlüssel sind „15“ (Stunde), „2026-12“ (Monat) oder „2026-12-16“ (Tag). */
function label(key: string, long = false) {
    if (key.length === 2) {
        return long
            ? `${Number(key)} bis ${Number(key) + 1} Uhr`
            : `${Number(key)} Uhr`;
    }

    if (key.length === 7) {
        return formatDay(
            `${key}-01`,
            long ? { month: 'long', year: 'numeric' } : { month: 'short' },
        );
    }

    return formatDay(
        key,
        long
            ? { weekday: 'long', day: 'numeric', month: 'long' }
            : { day: 'numeric', month: 'numeric' },
    );
}

const labels = computed(() => {
    const last = props.points.length - 1;
    const room = Math.max(2, Math.floor(width.value / 75));
    const every = Math.max(1, Math.ceil(props.points.length / room));

    // Vom Ende her zählen, damit der aktuelle Wert immer beschriftet ist.
    return props.points
        .map((point, index) => ({ index, text: label(point.key) }))
        .filter(({ index }) => (last - index) % every === 0);
});

function pick(event: PointerEvent) {
    const left = (event.currentTarget as Element).getBoundingClientRect().left;
    const last = props.points.length - 1;
    const ratio = (event.clientX - left - PAD.left) / inner.value;
    active.value = Math.min(last, Math.max(0, Math.round(ratio * last)));
}

function step(by: number) {
    const last = props.points.length - 1;
    active.value =
        active.value === null
            ? last
            : Math.min(last, Math.max(0, active.value + by));
}
</script>

<template>
    <section>
        <div class="flex flex-wrap items-baseline justify-between gap-x-6">
            <h2 class="text-lg font-semibold">Verlauf</h2>
            <ul class="flex gap-4 text-sm text-muted-foreground">
                <li
                    v-for="line in lines"
                    :key="line.key"
                    class="flex items-center gap-2"
                >
                    <span
                        class="h-0.5 w-4 rounded-full"
                        :style="{ background: line.color }"
                    />{{ line.label }}
                </li>
            </ul>
        </div>

        <div ref="box" class="relative mt-3">
            <svg
                :viewBox="`0 0 ${width} ${HEIGHT}`"
                :height="HEIGHT"
                class="block w-full touch-pan-y rounded-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                role="img"
                tabindex="0"
                aria-label="Verlauf der Aufrufe und Besucher. Mit den Pfeiltasten durch die Werte gehen."
                @pointermove="pick"
                @pointerdown="pick"
                @pointerleave="active = null"
                @blur="active = null"
                @keydown.left.prevent="step(-1)"
                @keydown.right.prevent="step(1)"
                @keydown.esc="active = null"
            >
                <g v-for="tick in ticks" :key="tick">
                    <line
                        :x1="PAD.left"
                        :x2="width - PAD.right"
                        :y1="y(tick)"
                        :y2="y(tick)"
                        stroke="var(--border)"
                    />
                    <text
                        :x="PAD.left - 10"
                        :y="y(tick) + 4"
                        text-anchor="end"
                        class="fill-muted-foreground text-xs tabular-nums"
                    >
                        {{ formatNumber(tick) }}
                    </text>
                </g>
                <text
                    v-for="item in labels"
                    :key="item.index"
                    :x="x(item.index)"
                    :y="HEIGHT - 8"
                    :text-anchor="
                        points.length > 1 && item.index === points.length - 1
                            ? 'end'
                            : 'middle'
                    "
                    class="fill-muted-foreground text-xs"
                >
                    {{ item.text }}
                </text>

                <path :d="area" fill="var(--chart-1)" opacity="0.1" />
                <path
                    v-for="line in lines"
                    :key="line.key"
                    :d="path(line.key)"
                    fill="none"
                    :stroke="line.color"
                    stroke-width="2"
                    stroke-linejoin="round"
                    stroke-linecap="round"
                />

                <line
                    v-if="active !== null"
                    :x1="x(active)"
                    :x2="x(active)"
                    :y1="PAD.top"
                    :y2="BOTTOM"
                    stroke="var(--muted-foreground)"
                />
                <template v-if="active !== null || points.length === 1">
                    <circle
                        v-for="line in lines"
                        :key="line.key"
                        :cx="x(active ?? 0)"
                        :cy="y(points[active ?? 0][line.key])"
                        r="5"
                        :fill="line.color"
                        stroke="var(--background)"
                        stroke-width="2"
                    />
                </template>
            </svg>

            <div
                v-if="active !== null"
                role="status"
                class="pointer-events-none absolute top-2 z-10 rounded-md border bg-popover px-3 py-2 text-sm whitespace-nowrap"
                :style="
                    x(active) > width / 2
                        ? { right: `${width - x(active) + 12}px` }
                        : { left: `${x(active) + 12}px` }
                "
            >
                <p class="text-muted-foreground">
                    {{ label(points[active].key, true) }}
                </p>
                <p
                    v-for="line in lines"
                    :key="line.key"
                    class="mt-1 flex items-center gap-2"
                >
                    <span
                        class="h-0.5 w-3 rounded-full"
                        :style="{ background: line.color }"
                    />
                    <strong class="tabular-nums">{{
                        formatNumber(points[active][line.key])
                    }}</strong>
                    <span class="text-muted-foreground">{{ line.label }}</span>
                </p>
            </div>
        </div>

        <details class="mt-2 text-sm">
            <summary class="cursor-pointer text-muted-foreground">
                Als Tabelle anzeigen
            </summary>
            <div class="mt-3 max-h-80 overflow-y-auto">
                <table class="w-full max-w-md">
                    <thead class="text-left text-muted-foreground">
                        <tr>
                            <th class="py-1 font-normal">Zeit</th>
                            <th
                                v-for="line in lines"
                                :key="line.key"
                                class="py-1 text-right font-normal"
                            >
                                {{ line.label }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="point in points" :key="point.key">
                            <td class="py-1">{{ label(point.key, true) }}</td>
                            <td
                                v-for="line in lines"
                                :key="line.key"
                                class="py-1 text-right tabular-nums"
                            >
                                {{ formatNumber(point[line.key]) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </details>
    </section>
</template>

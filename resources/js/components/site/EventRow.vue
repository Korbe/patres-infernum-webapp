<script setup lang="ts">
import { computed } from 'vue';
import { dayParts, formatDay } from '@/lib/format';
import type { ClubEvent } from '@/types';

const props = defineProps<{ event: ClubEvent; past?: boolean }>();

const date = computed(() => dayParts(props.event.starts_on));
const kind = computed(() => {
    const base = props.event.type === 'lauf' ? 'Lauf' : 'Ausstellung';

    if (!props.event.is_own) {
        return base;
    }

    return props.event.type === 'lauf'
        ? 'Unser eigener Lauf'
        : 'Unsere eigene Ausstellung';
});
const when = computed(() => {
    const { starts_on: start, ends_on: end, starts_at: time } = props.event;
    const long = (day: string) =>
        formatDay(day, { day: 'numeric', month: 'long', year: 'numeric' });
    const days =
        end && end !== start
            ? `${long(start)} bis ${long(end)}`
            : `${date.value.weekday}, ${long(start)}`;

    return time ? `${days}, ab ${time} Uhr` : days;
});
</script>

<template>
    <li
        class="grid grid-cols-[4.5rem_1fr] items-center gap-x-5 border-t border-bone/15 py-5 sm:grid-cols-[6rem_1fr_auto] sm:gap-x-8"
        :class="{ 'opacity-85': past }"
    >
        <time
            :datetime="event.starts_on"
            class="font-display text-6xl leading-none font-semibold tabular-nums sm:text-7xl"
            :class="event.is_own && !past ? 'text-blaze' : 'text-bone'"
        >
            {{ date.day }}
            <span class="sr-only">{{ date.month }} {{ date.year }}</span>
        </time>
        <div class="min-w-0">
            <p class="text-sm text-smoke">
                {{ when }}
            </p>
            <h3
                class="font-display text-3xl leading-tight font-medium text-balance text-bone-light"
            >
                {{ event.title }}
            </h3>
            <p v-if="event.location" class="text-bone">{{ event.location }}</p>
            <p
                v-if="event.description"
                class="mt-1 max-w-prose whitespace-pre-line text-smoke"
            >
                {{ event.description }}
            </p>
        </div>
        <p
            class="col-start-2 mt-1 text-sm sm:col-start-3 sm:mt-0 sm:text-right"
            :class="event.is_own ? 'text-blaze' : 'text-smoke'"
        >
            {{ kind }}<template v-if="past">, vorbei</template>
        </p>
    </li>
</template>

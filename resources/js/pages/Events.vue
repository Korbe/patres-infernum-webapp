<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import EventRow from '@/components/site/EventRow.vue';
import PageHeader from '@/components/site/PageHeader.vue';
import type { ClubEvent } from '@/types';

const props = defineProps<{ upcoming: ClubEvent[]; past: ClubEvent[] }>();

type Filter = 'alle' | ClubEvent['type'];
const filter = ref<Filter>('alle');
const filters: { value: Filter; label: string }[] = [
    { value: 'alle', label: 'Alle' },
    { value: 'lauf', label: 'Läufe' },
    { value: 'ausstellung', label: 'Ausstellungen' },
];

const visible = (list: ClubEvent[]) =>
    list.filter((e) => filter.value === 'alle' || e.type === filter.value);
</script>

<template>
    <Head title="Termine" />
    <PageHeader
        title="Termine"
        lead="Hier trefft ihr uns: bei Läufen und Ausstellungen in Kärnten und darüber hinaus."
    />

    <div class="mx-auto max-w-4xl px-5 py-14 md:px-8 md:py-20">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter">
            <button
                v-for="item in filters"
                :key="item.value"
                type="button"
                class="cursor-pointer border px-4 py-2 font-medium transition-colors"
                :class="
                    filter === item.value
                        ? 'border-bone bg-bone text-pit'
                        : 'border-bone/30 hover:border-bone'
                "
                :aria-pressed="filter === item.value"
                @click="filter = item.value"
            >
                {{ item.label }}
            </button>
        </div>

        <h2 class="section-title mt-14">Kommende Termine</h2>
        <ul class="mt-6 border-b border-bone/15">
            <EventRow
                v-for="event in visible(props.upcoming)"
                :key="event.id"
                :event="event"
            />
            <li
                v-if="!visible(props.upcoming).length"
                class="border-t border-bone/15 py-8"
            >
                Zurzeit ist nichts geplant. Neue Termine stehen hier, sobald sie
                fix sind.
            </li>
        </ul>

        <template v-if="visible(props.past).length">
            <h2 class="section-title mt-16">Vergangene Termine</h2>
            <ul class="mt-6 border-b border-bone/15">
                <EventRow
                    v-for="event in visible(props.past)"
                    :key="event.id"
                    :event="event"
                    past
                />
            </ul>
        </template>
    </div>
</template>

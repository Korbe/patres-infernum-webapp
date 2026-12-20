<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDateTime } from '@/lib/format';
import { index, show } from '@/routes/admin/registrations';
import type { HostedRun, RegistrationListItem } from '@/types';

const props = defineProps<{
    runs: Pick<HostedRun, 'id' | 'title' | 'takes_place_at'>[];
    runId: number | null;
    registrations: RegistrationListItem[];
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Laufanmeldungen', href: index() }] },
});

const summary = computed(() => {
    const accepted = props.registrations.filter((r) => r.status === 'zugesagt');

    return {
        accepted: accepted.length,
        runners: accepted.reduce((sum, r) => sum + r.runners_count, 0),
    };
});

function selectRun(event: Event) {
    router.get(
        index({
            query: { lauf: (event.target as HTMLSelectElement).value },
        }).url,
    );
}
</script>

<template>
    <AdminPage title="Laufanmeldungen">
        <template v-if="runs.length" #actions>
            <select
                :value="runId"
                aria-label="Lauf auswählen"
                class="admin-select w-auto"
                @change="selectRun"
            >
                <option v-for="run in runs" :key="run.id" :value="run.id">
                    {{ run.title }}
                </option>
            </select>
        </template>

        <p v-if="registrations.length" class="mb-4 text-muted-foreground">
            {{ registrations.length }}
            {{ registrations.length === 1 ? 'Verein' : 'Vereine' }} angemeldet,
            {{ summary.accepted }} zugesagt mit {{ summary.runners }} Läufern.
        </p>
        <ul v-if="registrations.length" class="divide-y border-y">
            <li v-for="item in registrations" :key="item.id">
                <Link
                    :href="show(item.id)"
                    class="grid gap-x-6 gap-y-1 py-3 hover:bg-accent/50 sm:grid-cols-[1fr_11rem_8rem_6rem] sm:items-center"
                >
                    <span>
                        <span class="block font-medium">{{
                            item.club_name
                        }}</span>
                        <span class="text-sm text-muted-foreground">{{
                            item.chair_name
                        }}</span>
                    </span>
                    <span class="text-sm text-muted-foreground"
                        >{{ item.participants_count }} Teilnehmer, davon
                        {{ item.runners_count }} Läufer</span
                    >
                    <span class="text-sm text-muted-foreground">{{
                        formatDateTime(item.created_at, {
                            dateStyle: 'medium',
                        })
                    }}</span>
                    <span><StatusBadge :status="item.status" /></span>
                </Link>
            </li>
        </ul>
        <p v-else class="text-muted-foreground">
            Für diesen Lauf gibt es noch keine Anmeldungen.
        </p>
    </AdminPage>
</template>

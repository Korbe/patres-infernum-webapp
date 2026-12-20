<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatDay } from '@/lib/format';
import { index as registrations } from '@/routes/admin/registrations';
import { create, destroy, edit, index } from '@/routes/admin/runs';
import { destroy as destroyLists } from '@/routes/admin/runs/participant-lists';
import type { HostedRun } from '@/types';

defineProps<{
    runs: (HostedRun & {
        registrations_count: number;
        participant_lists_count: number;
    })[];
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Eigene Läufe', href: index() }] },
});
</script>

<template>
    <AdminPage
        title="Eigene Läufe"
        description="Läufe, die ihr veranstaltet und zu denen sich Vereine anmelden. Nach dem Anmeldeschluss sperrt sich das Formular von selbst. In den Terminkalender kommt der Lauf separat unter „Termine“."
    >
        <template #actions>
            <Button as-child><Link :href="create()">Lauf anlegen</Link></Button>
        </template>
        <ul v-if="runs.length" class="space-y-4">
            <li v-for="run in runs" :key="run.id" class="rounded-lg border p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold">{{ run.title }}</h2>
                        <p class="text-muted-foreground">
                            {{ formatDateTime(run.takes_place_at) }},
                            {{ run.location }}
                        </p>
                        <p class="mt-2">
                            <template v-if="run.is_open"
                                >Anmeldung offen bis
                                {{
                                    formatDay(run.registration_deadline)
                                }}</template
                            >
                            <template v-else>Anmeldung geschlossen</template>
                        </p>
                    </div>
                    <div class="flex shrink-0">
                        <Button as-child variant="ghost" size="icon">
                            <Link
                                :href="edit(run.id)"
                                :aria-label="`Bearbeiten: ${run.title}`"
                                ><Pencil
                            /></Link>
                        </Button>
                        <ConfirmDelete
                            icon-only
                            :url="destroy(run.id).url"
                            :title="`„${run.title}“ löschen?`"
                        />
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <Button as-child variant="secondary">
                        <Link :href="registrations({ query: { lauf: run.id } })"
                            >{{ run.registrations_count }}
                            {{
                                run.registrations_count === 1
                                    ? 'Anmeldung'
                                    : 'Anmeldungen'
                            }}
                            ansehen</Link
                        >
                    </Button>
                    <ConfirmDelete
                        v-if="run.participant_lists_count"
                        :url="destroyLists(run.id).url"
                        label="Teilnehmerlisten löschen"
                        :title="`${run.participant_lists_count} Teilnehmerlisten löschen?`"
                        description="Entfernt die hochgeladenen Listen mit Namen und Geburtsdaten. Die Anmeldungen selbst bleiben erhalten. Das lässt sich nicht rückgängig machen."
                    />
                </div>
            </li>
        </ul>
        <p v-else class="text-muted-foreground">Noch kein Lauf angelegt.</p>
    </AdminPage>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatDay, formatEventDate } from '@/lib/format';
import { dashboard } from '@/routes';
import { create as createEvent, index as events } from '@/routes/admin/events';
import { index as gallery } from '@/routes/admin/gallery';
import { index as members } from '@/routes/admin/members';
import { create as createPost, index as posts } from '@/routes/admin/posts';
import { show as showRegistration } from '@/routes/admin/registrations';
import { create as createRun, edit as editRun } from '@/routes/admin/runs';
import type { ClubEvent, HostedRun, Registration } from '@/types';

const props = defineProps<{
    counts: { events: number; members: number; images: number; posts: number };
    openRegistrations: Pick<
        Registration,
        'id' | 'club_name' | 'participants_count' | 'created_at' | 'hosted_run'
    >[];
    upcoming: ClubEvent[];
    run: HostedRun | null;
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Übersicht', href: dashboard() }] },
});

const tiles = computed(() => [
    { label: 'Kommende Termine', value: props.counts.events, href: events() },
    { label: 'News', value: props.counts.posts, href: posts() },
    { label: 'Mitglieder', value: props.counts.members, href: members() },
    { label: 'Bilder', value: props.counts.images, href: gallery() },
]);
</script>

<template>
    <AdminPage title="Übersicht">
        <template #actions>
            <Button as-child variant="secondary"
                ><Link :href="createEvent()">Termin eintragen</Link></Button
            >
            <Button as-child
                ><Link :href="createPost()">News schreiben</Link></Button
            >
        </template>

        <ul
            class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border bg-border lg:grid-cols-4"
        >
            <li v-for="tile in tiles" :key="tile.label" class="bg-background">
                <Link :href="tile.href" class="block p-5 hover:bg-accent">
                    <span class="block text-3xl font-semibold tabular-nums">{{
                        tile.value
                    }}</span>
                    <span class="text-sm text-muted-foreground">{{
                        tile.label
                    }}</span>
                </Link>
            </li>
        </ul>

        <div class="mt-10 grid gap-10 lg:grid-cols-2">
            <section>
                <h2 class="text-lg font-semibold">Offene Laufanmeldungen</h2>
                <ul
                    v-if="openRegistrations.length"
                    class="mt-3 divide-y border-y"
                >
                    <li v-for="item in openRegistrations" :key="item.id">
                        <Link
                            :href="showRegistration(item.id)"
                            class="flex justify-between gap-4 py-3 hover:text-primary"
                        >
                            <span>
                                <span class="block font-medium">{{
                                    item.club_name
                                }}</span>
                                <span class="text-sm text-muted-foreground">{{
                                    item.hosted_run.title
                                }}</span>
                            </span>
                            <span
                                class="text-right text-sm text-muted-foreground"
                                >{{
                                    item.participants_count
                                }}
                                Teilnehmer<br />{{
                                    formatDateTime(item.created_at)
                                }}</span
                            >
                        </Link>
                    </li>
                </ul>
                <p v-else class="mt-3 text-muted-foreground">
                    Alle Anmeldungen sind bearbeitet.
                </p>

                <p class="mt-6 text-sm">
                    <template v-if="run?.is_open"
                        >Die Anmeldung zur
                        <Link :href="editRun(run.id)" class="underline">{{
                            run.title
                        }}</Link>
                        läuft bis
                        {{ formatDay(run.registration_deadline) }}.</template
                    >
                    <template v-else
                        >Zurzeit ist keine Anmeldung offen.
                        <Link :href="createRun()" class="underline"
                            >Nächsten Lauf anlegen</Link
                        ></template
                    >
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold">Nächste Termine</h2>
                <ul v-if="upcoming.length" class="mt-3 divide-y border-y">
                    <li
                        v-for="event in upcoming"
                        :key="event.id"
                        class="flex justify-between gap-4 py-3"
                    >
                        <span class="font-medium">{{ event.title }}</span>
                        <span class="text-muted-foreground">{{
                            formatEventDate(event)
                        }}</span>
                    </li>
                </ul>
                <p v-else class="mt-3 text-muted-foreground">
                    Keine kommenden Termine eingetragen.
                </p>
            </section>
        </div>
    </AdminPage>
</template>

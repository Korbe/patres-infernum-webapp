<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { computed } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import { Button } from '@/components/ui/button';
import { formatEventDate } from '@/lib/format';
import { create, destroy, edit, index } from '@/routes/admin/events';
import type { ClubEvent } from '@/types';

const props = defineProps<{ upcoming: ClubEvent[]; past: ClubEvent[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Termine', href: index() }] },
});

const groups = computed(() => [
    { title: 'Kommend', events: props.upcoming },
    { title: 'Vergangen', events: props.past },
]);
</script>

<template>
    <AdminPage
        title="Termine"
        description="Läufe und Ausstellungen, wie sie auf der Startseite und unter /termine stehen."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()">Termin eintragen</Link></Button
            >
        </template>

        <section v-for="group in groups" :key="group.title" class="mb-10">
            <h2 class="mb-2 font-semibold">{{ group.title }}</h2>
            <ul v-if="group.events.length" class="divide-y border-y">
                <li
                    v-for="event in group.events"
                    :key="event.id"
                    class="flex items-center justify-between gap-4 py-2"
                >
                    <div
                        class="grid min-w-0 flex-1 gap-x-6 sm:grid-cols-[13rem_1fr_9rem]"
                    >
                        <span class="text-muted-foreground tabular-nums">{{
                            formatEventDate(event)
                        }}</span>
                        <span class="font-medium"
                            >{{ event.title
                            }}<span
                                v-if="event.location"
                                class="font-normal text-muted-foreground"
                                >, {{ event.location }}</span
                            ></span
                        >
                        <span class="text-sm text-muted-foreground"
                            >{{ event.type === 'lauf' ? 'Lauf' : 'Ausstellung'
                            }}{{ event.is_own ? ', eigene' : '' }}</span
                        >
                    </div>
                    <div class="flex shrink-0">
                        <Button as-child variant="ghost" size="icon">
                            <Link
                                :href="edit(event.id)"
                                :aria-label="`Bearbeiten: ${event.title}`"
                                ><Pencil
                            /></Link>
                        </Button>
                        <ConfirmDelete
                            icon-only
                            :url="destroy(event.id).url"
                            :title="`„${event.title}“ löschen?`"
                        />
                    </div>
                </li>
            </ul>
            <p v-else class="text-muted-foreground">Keine Einträge.</p>
        </section>
    </AdminPage>
</template>

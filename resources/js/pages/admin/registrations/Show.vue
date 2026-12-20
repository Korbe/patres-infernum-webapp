<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import { computed, ref } from 'vue';
import AdminField from '@/components/admin/AdminField.vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Textarea } from '@/components/ui/textarea';
import { formatDateTime } from '@/lib/format';
import {
    decide,
    destroy,
    index,
    participantList,
    signature,
} from '@/routes/admin/registrations';
import { destroy as destroyList } from '@/routes/admin/registrations/participant-list';
import type { Registration } from '@/types';

const props = defineProps<{ registration: Registration }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Laufanmeldungen', href: index() }] },
});

const details = computed(() => {
    const r = props.registration;

    return [
        ['Obfrau / Obmann', r.chair_name],
        ['Kontaktadresse', r.address],
        ['ZVR-Zahl', r.zvr],
        ['Anzahl der Teilnehmer', r.participants_count],
        ['Anzahl der Läufer', r.runners_count],
        ['Anreise', r.arrival_label],
        ['Gründungsjahr', r.founded_year],
        ['Maskenschnitzer', r.mask_carver],
        ['Fellausstatter', r.fur_supplier],
        ['Vereinsmitglieder insgesamt', r.members_count],
        ['Gegeneinladung', r.counter_invitation_label],
    ] as const;
});

const dialogOpen = ref(false);
const form = useForm({
    status: 'zugesagt' as 'zugesagt' | 'abgesagt',
    note: '',
});

function openDialog(status: 'zugesagt' | 'abgesagt') {
    form.status = status;
    form.clearErrors();
    dialogOpen.value = true;
}

function send() {
    form.post(decide(props.registration.id).url, {
        preserveScroll: true,
        onSuccess: () => {
            dialogOpen.value = false;
            form.reset('note');
        },
    });
}
</script>

<template>
    <AdminPage
        :title="registration.club_name"
        :description="`${registration.hosted_run.title}, angemeldet am ${formatDateTime(registration.created_at, { dateStyle: 'long', timeStyle: 'short' })}`"
    >
        <template #actions>
            <ConfirmDelete
                :url="destroy(registration.id).url"
                :title="`Anmeldung von ${registration.club_name} löschen?`"
                description="Teilnehmerliste und Unterschrift werden mitgelöscht. Das lässt sich nicht rückgängig machen."
            />
        </template>

        <div
            class="flex flex-wrap items-center justify-between gap-4 rounded-lg border p-4"
        >
            <p class="flex items-center gap-3">
                <StatusBadge :status="registration.status" />
                <span v-if="registration.decided_at" class="text-sm"
                    >E-Mail gesendet am
                    {{ formatDateTime(registration.decided_at) }}</span
                >
                <span v-else class="text-sm"
                    >Der Verein wartet auf eure Entscheidung.</span
                >
            </p>
            <div class="flex gap-2">
                <Button variant="secondary" @click="openDialog('abgesagt')"
                    >Absagen</Button
                >
                <Button @click="openDialog('zugesagt')">Zusagen</Button>
            </div>
        </div>

        <div class="mt-8 grid gap-10 lg:grid-cols-[1fr_20rem]">
            <div>
                <dl class="divide-y border-y">
                    <div class="grid gap-x-6 py-2.5 sm:grid-cols-[14rem_1fr]">
                        <dt class="text-muted-foreground">Telefon</dt>
                        <dd>
                            <a
                                :href="`tel:${registration.phone.replace(/[^+\d]/g, '')}`"
                                class="underline"
                                >{{ registration.phone }}</a
                            >
                        </dd>
                    </div>
                    <div class="grid gap-x-6 py-2.5 sm:grid-cols-[14rem_1fr]">
                        <dt class="text-muted-foreground">E-Mail</dt>
                        <dd class="break-words">
                            <a
                                :href="`mailto:${registration.email}`"
                                class="underline"
                                >{{ registration.email }}</a
                            >
                        </dd>
                    </div>
                    <div
                        v-for="[label, value] in details"
                        :key="label"
                        class="grid gap-x-6 py-2.5 sm:grid-cols-[14rem_1fr]"
                    >
                        <dt class="text-muted-foreground">{{ label }}</dt>
                        <dd class="min-w-0 break-words">{{ value }}</dd>
                    </div>
                </dl>
                <h2 class="mt-8 font-semibold">Vereinsgeschichte</h2>
                <p class="mt-2 break-words whitespace-pre-line">
                    {{ registration.history }}
                </p>
            </div>

            <div class="space-y-8">
                <section>
                    <h2 class="font-semibold">Teilnehmerliste</h2>
                    <template v-if="registration.has_participant_list">
                        <p class="mt-1 text-sm break-words">
                            {{ registration.participant_list_name }}
                        </p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <Button as-child variant="secondary"
                                ><a :href="participantList(registration.id).url"
                                    ><Download />Herunterladen</a
                                ></Button
                            >
                            <ConfirmDelete
                                :url="destroyList(registration.id).url"
                                title="Teilnehmerliste löschen?"
                                description="Entfernt die Datei mit Namen und Geburtsdaten. Die Anmeldung bleibt erhalten. Das lässt sich nicht rückgängig machen."
                            />
                        </div>
                    </template>
                    <p v-else class="mt-1 text-sm text-muted-foreground">
                        Wurde gelöscht.
                    </p>
                </section>
                <section>
                    <h2 class="font-semibold">Unterschrift</h2>
                    <img
                        :src="signature(registration.id).url"
                        :alt="`Unterschrift von ${registration.signature_name}`"
                        class="mt-2 w-full rounded-md border"
                    />
                    <p class="mt-2 text-sm text-muted-foreground">
                        {{ registration.signature_name }},
                        {{
                            formatDateTime(registration.terms_accepted_at, {
                                dateStyle: 'medium',
                                timeStyle: 'short',
                            })
                        }}
                    </p>
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer">
                            Unterschriebene Bedingungen
                        </summary>
                        <p
                            class="mt-2 leading-relaxed whitespace-pre-line text-muted-foreground"
                        >
                            {{ registration.terms_snapshot }}
                        </p>
                    </details>
                </section>
            </div>
        </div>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <form class="grid gap-5" @submit.prevent="send">
                    <DialogHeader>
                        <DialogTitle>{{
                            form.status === 'zugesagt'
                                ? 'Startplatz zusagen?'
                                : 'Anmeldung absagen?'
                        }}</DialogTitle>
                        <DialogDescription
                            >{{ registration.club_name }} bekommt sofort eine
                            E-Mail an
                            {{ registration.email }}.</DialogDescription
                        >
                    </DialogHeader>
                    <AdminField
                        id="note"
                        label="Nachricht dazu (optional)"
                        :error="form.errors.note ?? form.errors.status"
                    >
                        <Textarea id="note" v-model="form.note" rows="4" />
                    </AdminField>
                    <DialogFooter class="gap-2">
                        <Button
                            type="button"
                            variant="secondary"
                            @click="dialogOpen = false"
                            >Abbrechen</Button
                        >
                        <Button :disabled="form.processing">{{
                            form.status === 'zugesagt'
                                ? 'Zusage senden'
                                : 'Absage senden'
                        }}</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AdminPage>
</template>

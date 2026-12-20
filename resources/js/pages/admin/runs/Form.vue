<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AdminField from '@/components/admin/AdminField.vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { toDateTimeInput } from '@/lib/format';
import { index, store, update } from '@/routes/admin/runs';
import type { HostedRun } from '@/types';

const props = defineProps<{
    run: HostedRun | null;
    template: Pick<HostedRun, 'location' | 'intro' | 'info' | 'terms'> | null;
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Eigene Läufe', href: index() }] },
});

const source = props.run ?? props.template;

const form = useForm({
    title: props.run?.title ?? '',
    takes_place_at: toDateTimeInput(props.run?.takes_place_at),
    location: source?.location ?? '',
    registration_deadline: props.run?.registration_deadline ?? '',
    registration_enabled: props.run?.registration_enabled ?? true,
    intro: source?.intro ?? '',
    info: source?.info ?? '',
    terms: source?.terms ?? '',
});

function submit() {
    form.submit(props.run ? update(props.run.id) : store());
}
</script>

<template>
    <AdminPage
        :title="run ? 'Lauf bearbeiten' : 'Lauf anlegen'"
        :description="
            template
                ? 'Die Texte stammen vom letzten Lauf. Bitte Datum, Uhrzeiten und Nummer darin prüfen.'
                : undefined
        "
    >
        <form
            class="grid max-w-3xl gap-6 sm:grid-cols-2"
            @submit.prevent="submit"
        >
            <AdminField
                id="title"
                class="sm:col-span-2"
                label="Titel"
                :error="form.errors.title"
            >
                <Input
                    id="title"
                    v-model="form.title"
                    placeholder="7. Ossiacher Höllennacht"
                    required
                />
            </AdminField>
            <AdminField
                id="takes_place_at"
                label="Datum und Uhrzeit"
                :error="form.errors.takes_place_at"
            >
                <Input
                    id="takes_place_at"
                    v-model="form.takes_place_at"
                    type="datetime-local"
                    required
                />
            </AdminField>
            <AdminField
                id="registration_deadline"
                label="Anmeldeschluss"
                hint="Gilt bis Ende dieses Tages"
                :error="form.errors.registration_deadline"
            >
                <Input
                    id="registration_deadline"
                    v-model="form.registration_deadline"
                    type="date"
                    required
                />
            </AdminField>
            <AdminField
                id="location"
                class="sm:col-span-2"
                label="Ort"
                :error="form.errors.location"
            >
                <Input id="location" v-model="form.location" required />
            </AdminField>
            <AdminField
                id="intro"
                class="sm:col-span-2"
                label="Begrüßung"
                :error="form.errors.intro"
            >
                <Textarea id="intro" v-model="form.intro" rows="8" />
            </AdminField>
            <AdminField
                id="info"
                class="sm:col-span-2"
                label="Eckdaten"
                hint="Jede Zeile wird ein eigener Punkt."
                :error="form.errors.info"
            >
                <Textarea id="info" v-model="form.info" rows="10" />
            </AdminField>
            <AdminField
                id="terms"
                class="sm:col-span-2"
                label="Teilnahmebedingungen"
                hint="Jede Zeile wird ein eigener Punkt. Bereits eingegangene Anmeldungen behalten die Fassung, die unterschrieben wurde."
                :error="form.errors.terms"
            >
                <Textarea id="terms" v-model="form.terms" rows="16" />
            </AdminField>
            <label class="flex items-center gap-3 sm:col-span-2">
                <input
                    v-model="form.registration_enabled"
                    type="checkbox"
                    class="size-4 accent-primary"
                />
                Anmeldung bis zum Anmeldeschluss offen
            </label>
            <div class="flex gap-3 sm:col-span-2">
                <Button :disabled="form.processing">Speichern</Button>
                <Button as-child variant="ghost"
                    ><Link :href="index()">Abbrechen</Link></Button
                >
            </div>
        </form>
    </AdminPage>
</template>

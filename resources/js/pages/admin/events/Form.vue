<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AdminField from '@/components/admin/AdminField.vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { index, store, update } from '@/routes/admin/events';
import type { ClubEvent } from '@/types';

const props = defineProps<{ event: ClubEvent | null }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Termine', href: index() }] },
});

const form = useForm({
    title: props.event?.title ?? '',
    type: props.event?.type ?? 'lauf',
    starts_on: props.event?.starts_on ?? '',
    ends_on: props.event?.ends_on ?? '',
    starts_at: props.event?.starts_at ?? '',
    location: props.event?.location ?? '',
    description: props.event?.description ?? '',
    is_own: props.event?.is_own ?? false,
});

function submit() {
    form.submit(props.event ? update(props.event.id) : store());
}
</script>

<template>
    <AdminPage :title="event ? 'Termin bearbeiten' : 'Termin eintragen'">
        <form
            class="grid max-w-2xl gap-6 sm:grid-cols-2"
            @submit.prevent="submit"
        >
            <AdminField
                id="title"
                class="sm:col-span-2"
                label="Titel"
                hint="Meist der Ort, zum Beispiel „Villach Stadt“"
                :error="form.errors.title"
            >
                <Input id="title" v-model="form.title" required />
            </AdminField>
            <AdminField id="type" label="Art" :error="form.errors.type">
                <select id="type" v-model="form.type" class="admin-select">
                    <option value="lauf">Lauf</option>
                    <option value="ausstellung">Ausstellung</option>
                </select>
            </AdminField>
            <AdminField
                id="starts_at"
                label="Beginn (optional)"
                :error="form.errors.starts_at"
            >
                <Input id="starts_at" v-model="form.starts_at" type="time" />
            </AdminField>
            <AdminField
                id="starts_on"
                label="Datum"
                :error="form.errors.starts_on"
            >
                <Input
                    id="starts_on"
                    v-model="form.starts_on"
                    type="date"
                    required
                />
            </AdminField>
            <AdminField
                id="ends_on"
                label="Letzter Tag (optional)"
                hint="Nur bei mehrtägigen Terminen"
                :error="form.errors.ends_on"
            >
                <Input id="ends_on" v-model="form.ends_on" type="date" />
            </AdminField>
            <AdminField
                id="location"
                class="sm:col-span-2"
                label="Genauer Ort (optional)"
                :error="form.errors.location"
            >
                <Input id="location" v-model="form.location" />
            </AdminField>
            <AdminField
                id="description"
                class="sm:col-span-2"
                label="Beschreibung (optional)"
                :error="form.errors.description"
            >
                <Textarea
                    id="description"
                    v-model="form.description"
                    rows="4"
                />
            </AdminField>
            <label class="flex items-center gap-3 sm:col-span-2">
                <input
                    v-model="form.is_own"
                    type="checkbox"
                    class="size-4 accent-primary"
                />
                Wir sind selbst Veranstalter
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

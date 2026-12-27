<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AdminField from '@/components/admin/AdminField.vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ImageInput from '@/components/admin/ImageInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, store, update } from '@/routes/admin/members';
import type { Member } from '@/types';

const props = defineProps<{ member: Member | null }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Mitglieder', href: index() }] },
});

const form = useForm({
    name: props.member?.name ?? '',
    role: props.member?.role ?? '',
    image: null as File | null,
    remove_image: false,
});

function submit() {
    // Dateien gehen nur per POST, daher wird PUT als Feld mitgeschickt.
    form.transform((data) => ({
        ...data,
        ...(props.member ? { _method: 'put' } : {}),
    })).post(props.member ? update(props.member.id).url : store().url, {
        forceFormData: true,
    });
}
</script>

<template>
    <AdminPage :title="member ? 'Mitglied bearbeiten' : 'Mitglied hinzufügen'">
        <form class="grid max-w-2xl gap-6" @submit.prevent="submit">
            <AdminField id="name" label="Name" :error="form.errors.name">
                <Input id="name" v-model="form.name" required />
            </AdminField>
            <AdminField
                id="role"
                label="Funktion"
                hint="Zum Beispiel Obmann, Kassierin oder Läufer"
                :error="form.errors.role"
            >
                <Input id="role" v-model="form.role" required />
            </AdminField>
            <AdminField
                id="image"
                label="Bild (optional)"
                hint="JPG, PNG oder WebP, höchstens 15 MB. Am besten im Querformat 3:2, zum Beispiel 1536 × 1024 Pixel."
                :error="form.errors.image"
            >
                <ImageInput
                    id="image"
                    v-model:file="form.image"
                    v-model:remove="form.remove_image"
                    :current="member?.image_url"
                />
            </AdminField>
            <div class="flex gap-3">
                <Button :disabled="form.processing">Speichern</Button>
                <Button as-child variant="ghost"
                    ><Link :href="index()">Abbrechen</Link></Button
                >
            </div>
        </form>
    </AdminPage>
</template>

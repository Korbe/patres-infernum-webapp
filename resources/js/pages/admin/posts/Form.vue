<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AdminField from '@/components/admin/AdminField.vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ImageInput from '@/components/admin/ImageInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { toDateTimeInput } from '@/lib/format';
import { index, store, update } from '@/routes/admin/posts';
import { show } from '@/routes/news';
import type { Post } from '@/types';

const props = defineProps<{ post: Post | null }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'News', href: index() }] },
});

const form = useForm({
    title: props.post?.title ?? '',
    body: props.post?.body ?? '',
    published_at: toDateTimeInput(
        props.post ? props.post.published_at : new Date().toISOString(),
    ),
    image: null as File | null,
    remove_image: false,
});

function submit() {
    form.transform((data) => ({
        ...data,
        ...(props.post ? { _method: 'put' } : {}),
    })).post(props.post ? update(props.post.id).url : store().url, {
        forceFormData: true,
    });
}
</script>

<template>
    <AdminPage :title="post ? 'News bearbeiten' : 'News schreiben'">
        <template v-if="post" #actions>
            <Button as-child variant="secondary"
                ><a :href="show(post.slug).url" target="_blank"
                    >Auf der Webseite ansehen</a
                ></Button
            >
        </template>
        <form class="grid max-w-2xl gap-6" @submit.prevent="submit">
            <AdminField id="title" label="Titel" :error="form.errors.title">
                <Input id="title" v-model="form.title" required />
            </AdminField>
            <AdminField
                id="body"
                label="Text"
                hint="Absätze und Zeilenumbrüche werden übernommen."
                :error="form.errors.body"
            >
                <Textarea id="body" v-model="form.body" rows="12" />
            </AdminField>
            <AdminField
                id="image"
                label="Bild (optional)"
                hint="JPG, PNG oder WebP, höchstens 15 MB"
                :error="form.errors.image"
            >
                <ImageInput
                    id="image"
                    v-model:file="form.image"
                    v-model:remove="form.remove_image"
                    :current="post?.image_url"
                />
            </AdminField>
            <AdminField
                id="published_at"
                class="max-w-xs"
                label="Veröffentlichen am"
                hint="Leer lassen, um einen Entwurf zu speichern. Ein Datum in der Zukunft plant die News ein."
                :error="form.errors.published_at"
            >
                <Input
                    id="published_at"
                    v-model="form.published_at"
                    type="datetime-local"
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

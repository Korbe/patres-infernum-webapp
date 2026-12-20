<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { GripVertical, Upload } from '@lucide/vue';
import { ref, useTemplateRef } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import { Input } from '@/components/ui/input';
import { useSortableGrid } from '@/composables/useSortableGrid';
import { destroy, index, reorder, store, update } from '@/routes/admin/gallery';
import type { GalleryImage } from '@/types';

const props = defineProps<{ images: GalleryImage[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Gallerie', href: index() }] },
});

const total = ref(0);
const finished = ref(0);
const failures = ref<{ name: string; message: string }[]>([]);
const dragging = ref(false);

function label(image: GalleryImage) {
    return image.caption || `Bild ${image.id}`;
}

const grid = useTemplateRef<HTMLElement>('grid');
const { order, announcement, moveByKey } = useSortableGrid(grid, {
    items: () => props.images,
    label,
    url: reorder().url,
    // Speichern würde einen laufenden Upload abbrechen.
    disabled: () => total.value > 0,
});

function uploadOne(file: File): Promise<void> {
    return new Promise((resolve) => {
        let settled = false;
        router.post(
            store().url,
            { image: file },
            {
                forceFormData: true,
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => (settled = true),
                onError: (errors) => {
                    settled = true;
                    failures.value.push({
                        name: file.name,
                        message: Object.values(errors)[0],
                    });
                },
                onFinish: () => {
                    if (!settled) {
                        failures.value.push({
                            name: file.name,
                            message: 'Upload fehlgeschlagen.',
                        });
                    }

                    finished.value++;
                    resolve();
                },
            },
        );
    });
}

async function upload(files: FileList | null | undefined) {
    if (!files?.length || total.value) {
        return;
    }

    const queue = Array.from(files);
    failures.value = [];
    finished.value = 0;
    total.value = queue.length;

    for (const file of queue) {
        await uploadOne(file);
    }

    total.value = 0;
}

function onPick(event: Event) {
    const input = event.target as HTMLInputElement;
    void upload(input.files).then(() => (input.value = ''));
}

function onDrop(event: DragEvent) {
    dragging.value = false;
    void upload(event.dataTransfer?.files);
}

function saveCaption(image: GalleryImage, event: Event) {
    const caption = (event.target as HTMLInputElement).value.trim();

    if (caption !== (image.caption ?? '')) {
        router.put(
            update(image.id).url,
            { caption },
            { preserveScroll: true, preserveState: true },
        );
    }
}
</script>

<template>
    <AdminPage
        title="Gallerie"
        description="Öffentlich sichtbar unter /gallerie. Bilder werden beim Hochladen verkleinert, Aufnahmeort und andere Metadaten entfernt."
    >
        <label
            class="flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-dashed p-10 text-center focus-within:border-ring hover:bg-accent/50"
            :class="dragging ? 'border-primary bg-accent/50' : ''"
            @dragover.prevent="dragging = true"
            @dragleave="dragging = false"
            @drop.prevent="onDrop"
        >
            <Upload class="size-7 text-muted-foreground" />
            <span class="font-medium" aria-live="polite">{{
                total
                    ? `Bild ${Math.min(finished + 1, total)} von ${total} wird hochgeladen`
                    : 'Bilder auswählen oder hierher ziehen'
            }}</span>
            <span class="text-sm text-muted-foreground"
                >JPG, PNG oder WebP, je höchstens 15 MB, auch mehrere auf
                einmal</span
            >
            <input
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp"
                class="sr-only"
                :disabled="total > 0"
                @change="onPick"
            />
        </label>

        <ul
            v-if="failures.length"
            role="alert"
            class="mt-4 space-y-1 text-sm text-red-500"
        >
            <li v-for="failure in failures" :key="failure.name">
                {{ failure.name }}: {{ failure.message }}
            </li>
        </ul>

        <p v-if="order.length > 1" class="mt-8 text-sm text-muted-foreground">
            Zum Sortieren die Bilder an die gewünschte Stelle ziehen. Neue
            Bilder kommen nach vorne.
        </p>
        <ul
            v-show="order.length"
            ref="grid"
            class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4"
        >
            <li
                v-for="(image, position) in order"
                :key="image.id"
                class="overflow-hidden rounded-lg border bg-background select-none"
            >
                <div
                    class="relative aspect-square cursor-grab bg-muted active:cursor-grabbing"
                >
                    <img
                        :src="image.thumb_url"
                        :alt="image.caption ?? ''"
                        loading="lazy"
                        draggable="false"
                        class="size-full object-cover"
                    />
                    <div
                        class="absolute inset-x-0 top-0 flex justify-between bg-linear-to-b from-black/75 to-transparent p-1.5 pb-6"
                    >
                        <button
                            type="button"
                            class="flex size-9 cursor-grab items-center justify-center rounded-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                            :aria-label="`${label(image)} verschieben, mit den Pfeiltasten`"
                            @keydown="moveByKey($event, position)"
                        >
                            <GripVertical class="size-4" />
                        </button>
                        <div data-no-drag>
                            <ConfirmDelete
                                icon-only
                                :url="destroy(image.id).url"
                                title="Bild löschen?"
                            />
                        </div>
                    </div>
                </div>
                <div class="p-2" data-no-drag>
                    <Input
                        :default-value="image.caption ?? ''"
                        placeholder="Bildtext (optional)"
                        aria-label="Bildtext"
                        maxlength="255"
                        @change="saveCaption(image, $event)"
                    />
                </div>
            </li>
        </ul>
        <p v-if="!order.length" class="mt-8 text-muted-foreground">
            Noch keine Bilder.
        </p>
        <p class="sr-only" aria-live="polite">{{ announcement }}</p>
    </AdminPage>
</template>

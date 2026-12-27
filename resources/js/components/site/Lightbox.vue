<script setup lang="ts">
import { ChevronLeft, ChevronRight, X } from '@lucide/vue';
import { computed, nextTick, ref, useTemplateRef } from 'vue';

const props = defineProps<{
    images: { url: string; alt: string; caption?: string | null }[];
}>();

const dialog = useTemplateRef<HTMLDialogElement>('dialog');
const position = ref<number | null>(null);
const active = computed(() =>
    position.value === null ? undefined : props.images[position.value],
);

async function open(index: number) {
    position.value = index;
    await nextTick();
    dialog.value?.showModal();
}

function step(by: number) {
    if (position.value !== null) {
        position.value =
            (position.value + by + props.images.length) % props.images.length;
    }
}

defineExpose({ open });
</script>

<template>
    <dialog
        ref="dialog"
        aria-label="Bildansicht"
        class="m-0 h-dvh max-h-none w-screen max-w-none bg-pit/95 p-0 text-bone-light backdrop:bg-black/80"
        @close="position = null"
        @keydown.left="step(-1)"
        @keydown.right="step(1)"
        @click.self="dialog?.close()"
    >
        <figure
            v-if="active"
            class="pointer-events-none flex h-full flex-col items-center justify-center gap-4 px-4 py-16 md:px-20"
        >
            <img
                :src="active.url"
                :alt="active.alt"
                class="max-h-full min-h-0 max-w-full object-contain"
            />
            <figcaption v-if="active.caption" class="text-center text-lg">
                {{ active.caption }}
            </figcaption>
        </figure>
        <button
            type="button"
            class="absolute top-3 right-3 cursor-pointer p-3 hover:text-blaze"
            aria-label="Schließen"
            @click="dialog?.close()"
        >
            <X class="size-7" />
        </button>
        <template v-if="images.length > 1">
            <button
                type="button"
                class="absolute bottom-3 left-3 cursor-pointer p-3 hover:text-blaze md:top-1/2 md:bottom-auto"
                aria-label="Vorheriges Bild"
                @click="step(-1)"
            >
                <ChevronLeft class="size-9" />
            </button>
            <button
                type="button"
                class="absolute right-3 bottom-3 cursor-pointer p-3 hover:text-blaze md:top-1/2 md:bottom-auto"
                aria-label="Nächstes Bild"
                @click="step(1)"
            >
                <ChevronRight class="size-9" />
            </button>
        </template>
    </dialog>
</template>

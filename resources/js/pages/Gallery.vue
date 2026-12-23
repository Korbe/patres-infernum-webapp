<script setup lang="ts">
import { ChevronLeft, ChevronRight, X } from '@lucide/vue';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import PageHeader from '@/components/site/PageHeader.vue';
import { useClub } from '@/composables/useClub';
import type { GalleryImage } from '@/types';

const props = defineProps<{ images: GalleryImage[] }>();
const club = useClub();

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
</script>

<template>
    <PageHeader
        title="Galerie"
        lead="Bilder von Läufen, Ausstellungen und aus dem Vereinsleben."
    />

    <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <!-- Zeilen von links nach rechts: Jedes Bild wächst mit seinem Seitenverhältnis, dadurch sind alle in einer Zeile gleich hoch. -->
        <ul
            v-if="images.length"
            class="flex flex-wrap gap-3 [--row:9rem] after:grow-[999] after:content-[''] sm:gap-4 sm:[--row:13rem] lg:[--row:16rem]"
        >
            <li
                v-for="(image, index) in images"
                :key="image.id"
                class="max-w-full"
                :style="{
                    flexGrow: image.width / image.height,
                    flexBasis: `calc(var(--row) * ${image.width / image.height})`,
                }"
            >
                <button
                    type="button"
                    class="group block size-full cursor-zoom-in overflow-hidden bg-ash"
                    :aria-label="`Bild ${index + 1} groß anzeigen${image.caption ? `: ${image.caption}` : ''}`"
                    @click="open(index)"
                >
                    <img
                        :src="image.thumb_url"
                        :alt="
                            image.caption ??
                            `Patres Infernum, Bild ${index + 1}`
                        "
                        :width="image.width"
                        :height="image.height"
                        loading="lazy"
                        class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                </button>
            </li>
        </ul>
        <p v-else class="text-lg">
            Die ersten Bilder folgen in Kürze. Bis dahin findet ihr uns auf
            <a
                :href="club.instagram"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Instagram</a
            >.
        </p>
    </div>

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
                :src="active.image_url"
                :alt="active.caption ?? ''"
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

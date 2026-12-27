<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import Lightbox from '@/components/site/Lightbox.vue';
import PageHeader from '@/components/site/PageHeader.vue';
import { useClub } from '@/composables/useClub';
import type { GalleryImage } from '@/types';

const props = defineProps<{ images: GalleryImage[] }>();
const club = useClub();

const lightbox = useTemplateRef('lightbox');

const label = (image: GalleryImage, index: number) =>
    image.caption ?? `Patres Infernum, Bild ${index + 1}`;
const slides = computed(() =>
    props.images.map((image, index) => ({
        url: image.image_url,
        alt: label(image, index),
        caption: image.caption,
    })),
);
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
                    @click="lightbox?.open(index)"
                >
                    <img
                        :src="image.thumb_url"
                        :alt="label(image, index)"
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

    <Lightbox ref="lightbox" :images="slides" />
</template>

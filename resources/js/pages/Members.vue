<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import Lightbox from '@/components/site/Lightbox.vue';
import PageHeader from '@/components/site/PageHeader.vue';
import type { Member } from '@/types';

const props = defineProps<{ members: Member[] }>();

const lightbox = useTemplateRef('lightbox');

const withImage = computed(() =>
    props.members.filter((member) => member.image_url),
);
const slides = computed(() =>
    withImage.value.map((member) => ({
        url: member.image_url ?? '',
        alt: `${member.name}, ${member.role}`,
        caption: `${member.name}, ${member.role}`,
    })),
);
</script>

<template>
    <PageHeader title="Mitglieder" lead="Die Gesichter hinter den Masken." />

    <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <ul
            v-if="members.length"
            class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3"
        >
            <li v-for="member in members" :key="member.id">
                <button
                    v-if="member.thumb_url"
                    type="button"
                    class="group block aspect-[3/2] w-full cursor-zoom-in overflow-hidden bg-ash"
                    :aria-label="`Bild von ${member.name} groß anzeigen`"
                    @click="lightbox?.open(withImage.indexOf(member))"
                >
                    <img
                        :src="member.thumb_url"
                        :alt="member.name"
                        loading="lazy"
                        class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                </button>
                <div
                    v-else
                    class="flex aspect-[3/2] items-center justify-center bg-ash"
                >
                    <img
                        src="/images/emblem.webp"
                        alt=""
                        loading="lazy"
                        class="h-3/4 opacity-35"
                    />
                </div>
                <h2
                    class="mt-4 font-display text-3xl leading-tight font-medium text-bone-light"
                >
                    {{ member.name }}
                </h2>
                <p>{{ member.role }}</p>
            </li>
        </ul>
        <p v-else class="text-lg">
            Unsere Mitglieder stellen wir hier in Kürze vor.
        </p>
    </div>

    <Lightbox ref="lightbox" :images="slides" />
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/site/PageHeader.vue';
import type { Member } from '@/types';

defineProps<{ members: Member[] }>();
</script>

<template>
    <Head title="Mitglieder" />
    <PageHeader title="Mitglieder" lead="Die Gesichter hinter den Masken." />

    <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <ul
            v-if="members.length"
            class="grid grid-cols-2 gap-x-4 gap-y-10 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-4"
        >
            <li v-for="member in members" :key="member.id">
                <div class="aspect-[4/5] overflow-hidden bg-ash">
                    <img
                        v-if="member.image_url"
                        :src="member.image_url"
                        :alt="member.name"
                        loading="lazy"
                        class="size-full object-cover"
                    />
                    <div
                        v-else
                        class="flex size-full items-center justify-center"
                    >
                        <img
                            src="/images/emblem.webp"
                            alt=""
                            loading="lazy"
                            class="w-3/5 opacity-35"
                        />
                    </div>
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
</template>

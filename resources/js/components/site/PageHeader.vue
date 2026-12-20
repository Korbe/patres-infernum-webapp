<script setup lang="ts">
defineProps<{ title: string; lead?: string }>();
</script>

<template>
    <header
        class="relative isolate overflow-hidden border-b border-bone/15 pt-36 pb-12 md:pt-48 md:pb-16"
    >
        <div
            aria-hidden="true"
            class="absolute inset-0 -z-10 bg-[url('/images/hero-fire.webp')] bg-cover bg-[center_65%] opacity-60"
        />
        <div
            aria-hidden="true"
            class="absolute inset-0 -z-10 bg-linear-to-t from-pit via-pit/70 to-pit/50"
        />
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h1
                class="font-display text-5xl leading-[0.95] font-semibold text-balance wrap-break-word hyphens-auto text-bone-light sm:text-6xl md:text-8xl"
            >
                {{ title }}
            </h1>
            <p
                v-if="lead"
                class="mt-5 max-w-2xl text-lg leading-relaxed text-bone"
            >
                {{ lead }}
            </p>
            <slot />
        </div>
    </header>
</template>

<script setup lang="ts">
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="flex w-full max-w-sm flex-col gap-8">
            <div class="flex flex-col items-center gap-5">
                <a :href="home().url">
                    <img
                        src="/images/emblem.webp"
                        alt="Zur Startseite von Patres Infernum"
                        width="425"
                        height="313"
                        class="w-32"
                    />
                </a>
                <div class="space-y-2 text-center">
                    <h1 class="font-display text-4xl font-semibold">
                        {{ title }}
                    </h1>
                    <p class="text-center text-sm text-muted-foreground">
                        {{ description }}
                    </p>
                </div>
            </div>
            <slot />
        </div>
    </div>
</template>

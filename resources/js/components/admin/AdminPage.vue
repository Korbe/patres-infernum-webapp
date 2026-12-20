<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{ title: string; description?: string }>();
</script>

<template>
    <Head :title="title" />
    <div class="mx-auto w-full max-w-5xl px-4 py-8 md:px-8">
        <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">
                    {{ title }}
                </h1>
                <p
                    v-if="description"
                    class="mt-1 max-w-2xl text-muted-foreground"
                >
                    {{ description }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2"><slot name="actions" /></div>
        </div>
        <slot />
    </div>
</template>

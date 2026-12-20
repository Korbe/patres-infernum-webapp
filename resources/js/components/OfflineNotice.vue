<script setup lang="ts">
import { useOnline } from '@vueuse/core';

const online = useOnline();
</script>

<template>
    <div
        role="status"
        class="pointer-events-none fixed inset-x-0 top-20 z-50 flex justify-center px-4"
    >
        <p
            v-if="!online"
            class="rounded-md border border-bone/30 bg-soot px-4 py-2 text-sm text-bone-light"
        >
            Keine Internetverbindung
        </p>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    id: string;
    label: string;
    error?: string;
    hint?: string;
}>();
</script>

<template>
    <div>
        <label :for="id" class="mb-1.5 block font-medium text-bone-light">{{
            label
        }}</label>
        <p v-if="hint" :id="`${id}-hint`" class="mb-2 text-sm text-smoke">
            {{ hint }}
        </p>
        <slot
            :invalid="Boolean(error)"
            :describedby="
                error ? `${id}-error` : hint ? `${id}-hint` : undefined
            "
        />
        <p v-if="error" :id="`${id}-error`" class="site-error mt-1.5">
            {{ error }}
        </p>
    </div>
</template>

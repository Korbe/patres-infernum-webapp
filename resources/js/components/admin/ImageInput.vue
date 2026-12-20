<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { Button } from '@/components/ui/button';

const file = defineModel<File | null>('file', { required: true });
const remove = defineModel<boolean>('remove', { required: true });
const props = defineProps<{ id: string; current: string | null | undefined }>();

const preview = ref<string>();
const shown = computed(
    () => preview.value ?? (remove.value ? null : props.current),
);

function release() {
    if (preview.value) {
        URL.revokeObjectURL(preview.value);
        preview.value = undefined;
    }
}

function pick(event: Event) {
    release();
    file.value = (event.target as HTMLInputElement).files?.[0] ?? null;

    if (file.value) {
        preview.value = URL.createObjectURL(file.value);
        remove.value = false;
    }
}

onBeforeUnmount(release);
</script>

<template>
    <div class="flex flex-wrap items-start gap-4">
        <img
            v-if="shown"
            :src="shown"
            alt="Vorschau"
            class="h-36 max-w-full rounded-md border object-contain"
        />
        <div class="grid gap-2">
            <input
                :id="id"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                class="max-w-full text-sm file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-secondary file:px-3 file:py-2 file:font-medium file:text-secondary-foreground"
                @change="pick"
            />
            <Button
                v-if="current && !preview"
                type="button"
                variant="ghost"
                size="sm"
                class="justify-self-start"
                @click="remove = !remove"
                >{{ remove ? 'Bild behalten' : 'Bild entfernen' }}</Button
            >
        </div>
    </div>
</template>

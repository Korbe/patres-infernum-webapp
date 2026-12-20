<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

const props = withDefaults(
    defineProps<{
        url: string;
        title: string;
        description?: string;
        label?: string;
        iconOnly?: boolean;
    }>(),
    {
        label: 'Löschen',
        description: 'Das lässt sich nicht rückgängig machen.',
    },
);

const open = ref(false);
const busy = ref(false);
const error = ref<string>();

function confirm() {
    router.delete(props.url, {
        preserveScroll: true,
        onStart: () => {
            busy.value = true;
            error.value = undefined;
        },
        onSuccess: () => (open.value = false),
        onError: (errors) => (error.value = Object.values(errors)[0]),
        onFinish: () => (busy.value = false),
    });
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <Button
                type="button"
                variant="ghost"
                :size="iconOnly ? 'icon' : 'default'"
                :aria-label="iconOnly ? `${label}: ${title}` : undefined"
            >
                <Trash2 /><template v-if="!iconOnly">{{ label }}</template>
            </Button>
        </DialogTrigger>
        <DialogContent>
            <DialogHeader>
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription>{{ description }}</DialogDescription>
            </DialogHeader>
            <p v-if="error" role="alert" class="text-sm text-red-500">
                {{ error }}
            </p>
            <DialogFooter class="gap-2">
                <Button type="button" variant="secondary" @click="open = false"
                    >Abbrechen</Button
                >
                <Button
                    type="button"
                    variant="destructive"
                    :disabled="busy"
                    @click="confirm"
                    >{{ label }}</Button
                >
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>

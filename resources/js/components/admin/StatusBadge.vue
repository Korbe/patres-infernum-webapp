<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import type { RegistrationStatus } from '@/types';

defineProps<{ status: RegistrationStatus }>();

const labels: Record<RegistrationStatus, string> = {
    neu: 'Offen',
    zugesagt: 'Zugesagt',
    abgesagt: 'Abgesagt',
};
const styles: Record<RegistrationStatus, string> = {
    neu: 'bg-amber-200 text-amber-950',
    zugesagt: 'bg-green-200 text-green-950',
    abgesagt: 'bg-neutral-300 text-neutral-900',
};
</script>

<template>
    <Badge :class="styles[status]" class="border-transparent">{{
        labels[status]
    }}</Badge>
</template>

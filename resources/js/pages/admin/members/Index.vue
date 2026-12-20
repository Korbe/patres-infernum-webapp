<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { GripVertical, Pencil } from '@lucide/vue';
import { useTemplateRef } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import { Button } from '@/components/ui/button';
import { useSortableGrid } from '@/composables/useSortableGrid';
import { create, destroy, edit, index, reorder } from '@/routes/admin/members';
import type { Member } from '@/types';

const props = defineProps<{ members: Member[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Mitglieder', href: index() }] },
});

const grid = useTemplateRef<HTMLElement>('grid');
const { order, announcement, moveByKey } = useSortableGrid(grid, {
    items: () => props.members,
    label: (member) => member.name,
    url: reorder().url,
});
</script>

<template>
    <AdminPage
        title="Mitglieder"
        description="Öffentlich sichtbar unter /mitglieder. Zum Sortieren die Kacheln an die gewünschte Stelle ziehen."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()">Mitglied hinzufügen</Link></Button
            >
        </template>
        <ul
            v-show="order.length"
            ref="grid"
            class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4"
        >
            <li
                v-for="(member, position) in order"
                :key="member.id"
                class="relative aspect-square cursor-grab overflow-hidden rounded-lg border bg-muted select-none active:cursor-grabbing"
            >
                <img
                    :src="member.image_url ?? '/images/emblem.webp'"
                    alt=""
                    draggable="false"
                    class="size-full"
                    :class="
                        member.image_url
                            ? 'object-cover object-[50%_25%]'
                            : 'object-contain p-[20%] pb-[35%] opacity-40'
                    "
                />
                <div
                    class="absolute inset-x-0 top-0 flex justify-between bg-linear-to-b from-black/75 to-transparent p-1.5 pb-6"
                >
                    <button
                        type="button"
                        class="flex size-9 cursor-grab items-center justify-center rounded-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                        :aria-label="`${member.name} verschieben, mit den Pfeiltasten`"
                        @keydown="moveByKey($event, position)"
                    >
                        <GripVertical class="size-4" />
                    </button>
                    <div class="flex" data-no-drag>
                        <Button as-child variant="ghost" size="icon">
                            <Link
                                :href="edit(member.id)"
                                :aria-label="`Bearbeiten: ${member.name}`"
                                ><Pencil
                            /></Link>
                        </Button>
                        <ConfirmDelete
                            icon-only
                            :url="destroy(member.id).url"
                            :title="`${member.name} löschen?`"
                        />
                    </div>
                </div>
                <div
                    class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/90 via-black/65 to-transparent p-3 pt-10"
                >
                    <p class="truncate font-medium">{{ member.name }}</p>
                    <p class="truncate text-sm text-muted-foreground">
                        {{ member.role }}
                    </p>
                </div>
            </li>
        </ul>
        <p v-if="!order.length" class="text-muted-foreground">
            Noch keine Mitglieder eingetragen.
        </p>
        <p class="sr-only" aria-live="polite">{{ announcement }}</p>
    </AdminPage>
</template>

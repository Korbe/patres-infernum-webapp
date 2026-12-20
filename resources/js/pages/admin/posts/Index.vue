<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import ConfirmDelete from '@/components/admin/ConfirmDelete.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime } from '@/lib/format';
import { create, destroy, edit, index } from '@/routes/admin/posts';
import type { Post } from '@/types';

defineProps<{ posts: Post[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'News', href: index() }] },
});

function state(post: Post): string {
    if (!post.published_at) {
        return 'Entwurf';
    }

    const date = formatDateTime(post.published_at);

    return new Date(post.published_at) > new Date()
        ? `Erscheint am ${date}`
        : date;
}
</script>

<template>
    <AdminPage
        title="News"
        description="Die neuesten drei stehen auf der Startseite, alle unter /news."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()">News schreiben</Link></Button
            >
        </template>
        <ul v-if="posts.length" class="divide-y border-y">
            <li
                v-for="post in posts"
                :key="post.id"
                class="flex items-center justify-between gap-4 py-2"
            >
                <div class="min-w-0">
                    <p class="font-medium">{{ post.title }}</p>
                    <p class="text-sm text-muted-foreground">
                        {{ state(post) }}
                    </p>
                </div>
                <div class="flex shrink-0">
                    <Button as-child variant="ghost" size="icon">
                        <Link
                            :href="edit(post.id)"
                            :aria-label="`Bearbeiten: ${post.title}`"
                            ><Pencil
                        /></Link>
                    </Button>
                    <ConfirmDelete
                        icon-only
                        :url="destroy(post.id).url"
                        :title="`„${post.title}“ löschen?`"
                    />
                </div>
            </li>
        </ul>
        <p v-else class="text-muted-foreground">Noch keine News.</p>
    </AdminPage>
</template>

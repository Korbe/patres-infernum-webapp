<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/components/site/PageHeader.vue';
import PostCard from '@/components/site/PostCard.vue';
import type { Paginated, Post } from '@/types';

defineProps<{ posts: Paginated<Post> }>();
</script>

<template>
    <Head title="News" />
    <PageHeader title="News" lead="Was sich bei Patres Infernum tut." />

    <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <div
            v-if="posts.data.length"
            class="grid gap-6 md:grid-cols-2 lg:grid-cols-3"
        >
            <PostCard v-for="post in posts.data" :key="post.id" :post="post" />
        </div>
        <p v-else class="text-lg">Noch keine News.</p>

        <nav
            v-if="posts.last_page > 1"
            aria-label="Seiten"
            class="mt-12 flex items-center justify-between"
        >
            <Link
                v-if="posts.prev_page_url"
                :href="posts.prev_page_url"
                class="site-link"
                >Neuere News</Link
            >
            <span v-else />
            <span
                >Seite {{ posts.current_page }} von {{ posts.last_page }}</span
            >
            <Link
                v-if="posts.next_page_url"
                :href="posts.next_page_url"
                class="site-link"
                >Ältere News</Link
            >
            <span v-else />
        </nav>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/components/site/PageHeader.vue';
import PostCard from '@/components/site/PostCard.vue';
import { formatDateTime } from '@/lib/format';
import { index } from '@/routes/news';
import type { Post } from '@/types';

const props = defineProps<{ post: Post; more: Post[] }>();

// Platz fürs Bild schon vor dem Laden freihalten, damit der Text nicht springt.
const imageStyle = computed(() => {
    const { image_width: width, image_height: height } = props.post;

    return width && height
        ? {
              width: `min(100%, ${width}px, ${((75 * width) / height).toFixed(2)}svh)`,
          }
        : undefined;
});
</script>

<template>
    <article>
        <PageHeader :title="post.title">
            <p class="mt-5 text-bone">
                <time v-if="post.published_at" :datetime="post.published_at">{{
                    formatDateTime(post.published_at)
                }}</time>
                <span v-else class="text-blaze"
                    >Entwurf, nur für Admins sichtbar</span
                >
            </p>
        </PageHeader>
        <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
            <img
                v-if="post.image_url"
                :src="post.image_url"
                :alt="`Bild zu: ${post.title}`"
                :width="post.image_width ?? undefined"
                :height="post.image_height ?? undefined"
                :style="imageStyle"
                class="mb-10 h-auto max-h-[75svh] w-auto max-w-full"
            />
            <p
                v-if="post.body"
                class="max-w-[68ch] text-lg leading-relaxed whitespace-pre-line text-bone-light"
            >
                {{ post.body }}
            </p>
            <Link :href="index()" class="site-link mt-10 inline-block"
                >Alle News</Link
            >
        </div>
    </article>

    <section v-if="more.length" class="bg-ash/50 py-16">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h2 class="section-title">Weitere News</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <PostCard v-for="item in more" :key="item.id" :post="item" />
            </div>
        </div>
    </section>
</template>

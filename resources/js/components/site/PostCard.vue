<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { formatDateTime } from '@/lib/format';
import { show } from '@/routes/news';
import type { Post } from '@/types';

defineProps<{ post: Post }>();
</script>

<template>
    <article class="group relative flex flex-col bg-ash">
        <div class="aspect-[16/10] overflow-hidden bg-soot">
            <img
                v-if="post.image_url"
                :src="post.thumb_url ?? post.image_url"
                alt=""
                loading="lazy"
                class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
            <div v-else class="flex size-full items-center justify-center">
                <img
                    src="/images/emblem.webp"
                    alt=""
                    width="425"
                    height="313"
                    loading="lazy"
                    class="w-2/5 opacity-40"
                />
            </div>
        </div>
        <div class="flex flex-1 flex-col p-6">
            <time
                v-if="post.published_at"
                :datetime="post.published_at"
                class="text-sm text-smoke"
                >{{ formatDateTime(post.published_at) }}</time
            >
            <h3
                class="mt-1 font-display text-3xl leading-tight font-medium text-balance text-bone-light"
            >
                <Link
                    :href="show(post.slug)"
                    class="group-hover:text-blaze after:absolute after:inset-0 focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-blaze"
                    >{{ post.title }}</Link
                >
            </h3>
            <p v-if="post.body" class="mt-3 line-clamp-3 text-bone">
                {{ post.body }}
            </p>
        </div>
    </article>
</template>

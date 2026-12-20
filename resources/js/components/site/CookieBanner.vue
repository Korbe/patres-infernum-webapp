<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { useClub } from '@/composables/useClub';
import { useConsent } from '@/composables/useConsent';
import { privacy } from '@/routes';

const club = useClub();
const { bannerOpen, init, accept, decline } = useConsent(
    club.value.analyticsId,
);

onMounted(init);
</script>

<template>
    <section
        v-if="bannerOpen"
        aria-label="Cookie-Hinweis"
        class="fixed inset-x-0 bottom-0 z-50 border-t border-bone/25 bg-ash shadow-[0_-20px_60px_rgb(0_0_0/0.7)]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col gap-5 px-5 py-5 md:flex-row md:items-center md:gap-10 md:px-8"
        >
            <p class="text-[0.95rem] leading-relaxed text-bone-light md:flex-1">
                Wir benutzen Google Analytics, um zu sehen, wie unsere Seite
                genutzt wird. Dafür werden Cookies gesetzt, aber nur, wenn du
                zustimmst. Mehr dazu steht in der
                <Link :href="privacy()" class="site-link"
                    >Datenschutzerklärung</Link
                >.
            </p>
            <div class="grid grid-cols-2 gap-3 md:w-80">
                <button type="button" class="btn-bone" @click="decline">
                    Ablehnen
                </button>
                <button type="button" class="btn-bone" @click="accept">
                    Akzeptieren
                </button>
            </div>
        </div>
    </section>
</template>

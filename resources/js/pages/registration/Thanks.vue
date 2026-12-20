<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/components/site/PageHeader.vue';
import { home } from '@/routes';
import type { HostedRun } from '@/types';

defineProps<{ run: Pick<HostedRun, 'title' | 'slug' | 'takes_place_at'> }>();
</script>

<template>
    <Head title="Danke für eure Anmeldung">
        <meta head-key="robots" name="robots" content="noindex" />
    </Head>
    <PageHeader
        title="Eure Anmeldung ist da"
        :lead="`Danke, dass ihr bei der ${run.title} dabei sein wollt. Wir haben euch eine Bestätigung per E-Mail geschickt.`"
    />
    <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <h2 class="section-title">Wie es weitergeht</h2>
        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-bone-light">
            Die Anmeldung ist noch keine fixe Zusage, weil wir mehr Anfragen
            haben als Startplätze. Sobald wir entschieden haben, bekommt ihr
            eine E-Mail. Schaut bitte auch im Spam-Ordner nach.
        </p>
        <Link :href="home()" class="btn-bone mt-8">Zur Startseite</Link>
    </div>
</template>

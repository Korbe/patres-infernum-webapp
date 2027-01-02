<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import EmberCanvas from '@/components/site/EmberCanvas.vue';
import EventRow from '@/components/site/EventRow.vue';
import PostCard from '@/components/site/PostCard.vue';
import { formatDateTime, formatDay, formatTime } from '@/lib/format';
import { events } from '@/routes';
import { index as news } from '@/routes/news';
import { show as showRegistration } from '@/routes/registration';
import type { ClubEvent, HostedRun, Post } from '@/types';

const props = defineProps<{
    upcoming: ClubEvent[];
    recent: ClubEvent[];
    season: number;
    posts: Post[];
    run: HostedRun | null;
}>();

const next = computed(() => props.upcoming[0]);
const year = new Date().getFullYear();

const history = [
    {
        year: '2018',
        text: 'Im Jänner 2018 kam die Idee, und gesagt, getan: Alle wirkten mit, und so wurde Patres Infernum zum Leben erweckt.',
    },
    {
        year: '2019',
        text: 'Wir starten mit der eigenen Kindergruppe durch: Patres Infernum Kids. Unsere Kinder sind der große Mittelpunkt und wirken voller Stolz und Freude mit.',
    },
    {
        year: '2022',
        text: 'Seither sind wir Partner von Lautstark gegen Krebs Österreich und unterstützen den Verein, wo wir nur können.',
    },
];
</script>

<template>
    <section
        class="relative isolate flex min-h-svh flex-col items-center justify-end overflow-hidden pt-20"
    >
        <div
            aria-hidden="true"
            class="absolute inset-0 -z-10 bg-[url('/images/hero-fire.webp')] bg-cover bg-center"
        />
        <div
            aria-hidden="true"
            class="absolute inset-0 -z-10 bg-[linear-gradient(to_top,var(--color-pit)_4%,rgb(11_9_8/0.72)_38%,rgb(11_9_8/0.2)_70%,rgb(11_9_8/0.55))]"
        />
        <EmberCanvas class="-z-10" />

        <div class="flex w-full flex-1 items-center justify-center px-5">
            <!-- Feste Breite, damit der Text darunter beim Laden des Logos nicht springt -->
            <div class="hero-logo relative w-[min(100%,58.9svh,872px)]">
                <img
                    src="/images/logo-680.webp"
                    srcset="
                        /images/logo-480.webp 480w,
                        /images/logo-680.webp 680w,
                        /images/logo.webp     872w
                    "
                    sizes="min(100vw - 40px, 58.9svh, 872px)"
                    alt="Patres Infernum, gegründet 2018"
                    width="872"
                    height="858"
                    fetchpriority="high"
                    class="h-auto w-full"
                />
                <span
                    aria-hidden="true"
                    class="eye"
                    style="left: 42.3%; top: 50.2%"
                />
                <span
                    aria-hidden="true"
                    class="eye"
                    style="left: 59.6%; top: 50.2%"
                />
            </div>
        </div>

        <div
            class="mx-auto grid w-full max-w-6xl gap-8 px-5 pb-14 md:grid-cols-[1fr_auto] md:items-end md:px-8 md:pb-20"
        >
            <div>
                <h1>
                    <span
                        class="mb-4 block text-sm font-semibold tracking-[0.2em] text-blaze uppercase"
                        >Krampusgruppe aus Ossiach in Kärnten</span
                    >
                    <span class="sr-only">: </span>
                    <span
                        class="block max-w-3xl font-display text-5xl leading-[0.95] font-semibold text-balance text-bone-light sm:text-6xl lg:text-7xl"
                        >Grüß euch, liebe Fans, Freunde und Sponsoren!</span
                    >
                </h1>
                <p
                    class="mt-4 max-w-xl text-lg leading-relaxed text-bone-light"
                >
                    Freut euch mit uns auf die Saison {{ year }}. Wir hoffen,
                    wir sehen uns bei zahlreichen Läufen. Teuflische Grüße,
                    Patres Infernum
                </p>
            </div>
            <div v-if="next" class="md:text-right">
                <p class="text-bone">Nächster Termin</p>
                <p class="font-display text-4xl text-bone-light">
                    {{ next.title }}
                </p>
                <p class="text-bone-light">
                    {{
                        formatDay(next.starts_on, {
                            weekday: 'long',
                            day: 'numeric',
                            month: 'long',
                        })
                    }}
                </p>
                <a href="#termine" class="btn-ember mt-4">Alle Läufe ansehen</a>
            </div>
        </div>
    </section>

    <section id="termine" class="scroll-mt-20 py-20 md:py-28">
        <div
            class="mx-auto grid max-w-6xl gap-10 px-5 md:px-8 lg:grid-cols-[20rem_1fr] lg:gap-16"
        >
            <div class="lg:sticky lg:top-28 lg:self-start">
                <h2 class="section-title">Wo wir laufen</h2>
                <p class="mt-4 leading-relaxed">
                    Läufe und Ausstellungen der Saison {{ season }}. Kommt
                    vorbei, aber haltet Abstand.
                </p>
                <Link :href="events()" class="site-link mt-5 inline-block"
                    >Alle Termine der Saison</Link
                >
            </div>
            <div>
                <ul class="border-b border-bone/15">
                    <EventRow
                        v-for="event in upcoming"
                        :key="event.id"
                        :event="event"
                    />
                    <EventRow
                        v-for="event in recent"
                        :key="event.id"
                        :event="event"
                        past
                    />
                    <li
                        v-if="!upcoming.length && !recent.length"
                        class="border-t border-bone/15 py-8"
                    >
                        Die Termine für die nächste Saison folgen.
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="bg-ash py-20 md:py-28">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h2 class="section-title max-w-3xl">
                Nicht nur Freunde, sondern eine große Familie
            </h2>
            <p class="mt-5 max-w-2xl text-lg leading-relaxed">
                Wir sind eine Krampusgruppe aus Ossiach in Kärnten und bei
                Krampus- und Perchtenläufen in ganz Kärnten und darüber hinaus
                unterwegs. Der Zusammenhalt steht bei uns an erster Stelle.
            </p>
            <div class="mt-12 grid gap-12 lg:grid-cols-2 lg:gap-16">
                <ol class="space-y-9">
                    <li
                        v-for="step in history"
                        :key="step.year"
                        class="grid grid-cols-[5.5rem_1fr] gap-5"
                    >
                        <span
                            class="font-display text-5xl leading-none font-semibold text-blaze"
                            >{{ step.year }}</span
                        >
                        <p class="leading-relaxed text-bone-light">
                            {{ step.text }}
                        </p>
                    </li>
                </ol>
                <img
                    src="/images/team.webp"
                    srcset="/images/team-800.webp 800w, /images/team.webp 1330w"
                    sizes="(min-width: 1024px) 520px, 100vw"
                    alt="Gruppenfoto von Patres Infernum bei Nacht, einige bereits im Fell"
                    width="1330"
                    height="650"
                    loading="lazy"
                    class="w-full self-start object-cover"
                />
            </div>
        </div>
    </section>

    <section v-if="run" class="relative isolate overflow-hidden">
        <div
            aria-hidden="true"
            class="absolute inset-0 -z-10 bg-[url('/images/hero-fire.webp')] bg-cover bg-[center_85%]"
        />
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-pit/70" />
        <div
            class="mx-auto flex max-w-6xl flex-col gap-8 px-5 py-20 md:flex-row md:items-end md:justify-between md:px-8 md:py-28"
        >
            <div class="max-w-2xl">
                <h2 class="section-title">{{ run.title }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-bone-light">
                    {{ formatDateTime(run.takes_place_at) }}, ab
                    {{ formatTime(run.takes_place_at) }} Uhr,
                    {{ run.location }}.
                    <template v-if="run.is_open"
                        >Vereine können sich bis
                        {{ formatDay(run.registration_deadline) }}
                        anmelden.</template
                    >
                    <template v-else
                        >Die Anmeldung für Vereine ist geschlossen.</template
                    >
                </p>
            </div>
            <Link
                :href="showRegistration(run.slug)"
                :class="run.is_open ? 'btn-ember' : 'btn-bone'"
                class="shrink-0 self-start md:self-auto"
                >{{ run.is_open ? 'Verein anmelden' : 'Infos zum Lauf' }}</Link
            >
        </div>
    </section>

    <section v-if="posts.length" class="py-20 md:py-28">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="section-title">News</h2>
                <Link :href="news()" class="site-link">Alle News</Link>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <PostCard v-for="post in posts" :key="post.id" :post="post" />
            </div>
        </div>
    </section>
</template>

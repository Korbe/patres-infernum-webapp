<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import OfflineNotice from '@/components/OfflineNotice.vue';
import CookieBanner from '@/components/site/CookieBanner.vue';
import { useClub } from '@/composables/useClub';
import { useConsent } from '@/composables/useConsent';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import {
    dashboard,
    events,
    gallery,
    home,
    imprint,
    login,
    members,
    privacy,
} from '@/routes';
import { index as news } from '@/routes/news';
import { current as registration } from '@/routes/registration';

const club = useClub();
const page = usePage();
const { isCurrentOrParentUrl } = useCurrentUrl();
const { reopen } = useConsent(club.value.analyticsId);

const links = [
    { title: 'Termine', href: events() },
    { title: 'News', href: news() },
    { title: 'Mitglieder', href: members() },
    { title: 'Galerie', href: gallery() },
    { title: 'Laufanmeldung', href: registration() },
];

const open = ref(false);
const scrolled = ref(false);
const signedIn = computed(() => Boolean(page.props.auth.user));
const year = new Date().getFullYear();

const onScroll = () => (scrolled.value = window.scrollY > 24);
const onKey = (event: KeyboardEvent) => {
    if (event.key === 'Escape') {
        open.value = false;
    }
};
const stopNavigate = router.on('navigate', () => (open.value = false));

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('keydown', onKey);
});

onBeforeUnmount(() => {
    stopNavigate();
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('keydown', onKey);
});
</script>

<template>
    <div class="site flex min-h-svh flex-col bg-pit text-bone">
        <a
            href="#inhalt"
            class="btn-ember fixed top-2 left-2 z-[60] -translate-y-24 focus:translate-y-0"
            >Zum Inhalt springen</a
        >

        <header
            class="fixed inset-x-0 top-0 z-40 transition-colors duration-300"
            :class="
                scrolled || open
                    ? 'border-b border-bone/15 bg-pit/95'
                    : 'bg-linear-to-b from-pit/90 to-transparent'
            "
        >
            <div
                class="mx-auto flex h-18 max-w-6xl items-center justify-between px-5 md:px-8"
            >
                <Link
                    :href="home()"
                    class="flex items-center gap-3 font-display text-2xl font-semibold text-bone-light"
                >
                    <img
                        src="/images/emblem-180.webp"
                        alt=""
                        width="180"
                        height="133"
                        class="h-11 w-auto"
                    />
                    {{ club.name }}
                </Link>

                <nav aria-label="Hauptmenü" class="hidden lg:block">
                    <ul class="flex items-center gap-8">
                        <li v-for="link in links" :key="link.title">
                            <Link
                                :href="link.href"
                                class="border-b-2 py-1 font-medium transition-colors hover:text-blaze"
                                :class="
                                    isCurrentOrParentUrl(link.href)
                                        ? 'border-blaze text-bone-light'
                                        : 'border-transparent'
                                "
                                :aria-current="
                                    isCurrentOrParentUrl(link.href)
                                        ? 'page'
                                        : undefined
                                "
                                >{{ link.title }}</Link
                            >
                        </li>
                    </ul>
                </nav>

                <button
                    type="button"
                    class="-mr-2 p-2 text-bone-light lg:hidden"
                    :aria-expanded="open"
                    aria-controls="mobile-menu"
                    :aria-label="open ? 'Menü schließen' : 'Menü öffnen'"
                    @click="open = !open"
                >
                    <X v-if="open" class="size-7" />
                    <Menu v-else class="size-7" />
                </button>
            </div>

            <nav
                v-if="open"
                id="mobile-menu"
                aria-label="Hauptmenü"
                class="max-h-[calc(100svh-4.5rem)] overflow-y-auto border-t border-bone/15 px-5 pt-2 pb-8 lg:hidden"
            >
                <ul>
                    <li v-for="link in links" :key="link.title">
                        <Link
                            :href="link.href"
                            class="block border-b border-bone/15 py-4 font-display text-4xl font-medium"
                            :class="
                                isCurrentOrParentUrl(link.href)
                                    ? 'text-blaze'
                                    : 'text-bone-light'
                            "
                            >{{ link.title }}</Link
                        >
                    </li>
                </ul>
            </nav>
        </header>

        <main id="inhalt" class="flex-1">
            <slot />
        </main>

        <footer class="border-t border-bone/15 bg-pit">
            <div
                class="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr] md:px-8"
            >
                <div>
                    <img
                        src="/images/logo-480.webp"
                        :alt="`Logo von ${club.name}`"
                        width="480"
                        height="472"
                        loading="lazy"
                        class="w-36"
                    />
                </div>
                <div>
                    <h2 class="font-display text-2xl text-bone-light">
                        Kontakt
                    </h2>
                    <p class="mt-3">Obmann {{ club.chair }}</p>
                    <ul class="mt-1 space-y-1">
                        <li v-for="phone in club.phones" :key="phone">
                            <a
                                :href="`tel:${phone.replace(/\s/g, '').replace(/^0/, '+43')}`"
                                class="hover:text-blaze"
                                >{{ phone }}</a
                            >
                        </li>
                        <li>
                            <a
                                :href="`mailto:${club.email}`"
                                class="break-words hover:text-blaze"
                                >{{ club.email }}</a
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="font-display text-2xl text-bone-light">
                        Folgt uns
                    </h2>
                    <ul class="mt-3 space-y-1">
                        <li>
                            <a
                                :href="club.facebook"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="hover:text-blaze"
                                >Facebook</a
                            >
                        </li>
                        <li>
                            <a
                                :href="club.instagram"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="hover:text-blaze"
                                >Instagram</a
                            >
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-bone/15">
                <ul
                    class="mx-auto flex max-w-6xl flex-wrap gap-x-6 gap-y-2 px-5 py-5 text-sm text-smoke md:px-8"
                >
                    <li>© {{ year }} {{ club.name }}</li>
                    <li>
                        <Link :href="imprint()" class="hover:text-blaze"
                            >Impressum</Link
                        >
                    </li>
                    <li>
                        <Link :href="privacy()" class="hover:text-blaze"
                            >Datenschutz</Link
                        >
                    </li>
                    <li v-if="club.analyticsId">
                        <button
                            type="button"
                            class="cursor-pointer hover:text-blaze"
                            @click="reopen"
                        >
                            Cookie-Einstellungen
                        </button>
                    </li>
                    <!-- Bewusst kein Inertia-Link: Analytics soll nicht in den Adminbereich mitwandern. -->
                    <li class="sm:ml-auto">
                        <a
                            :href="signedIn ? dashboard().url : login().url"
                            class="hover:text-blaze"
                            >{{ signedIn ? 'Adminbereich' : 'Intern' }}</a
                        >
                    </li>
                </ul>
                <a
                    href="https://korbitsch.at"
                    target="_blank"
                    rel="noopener"
                    class="mx-auto mt-4 mb-3 block w-fit"
                >
                    <img
                        src="/images/korbitsch.webp"
                        alt="Korbitsch Lukas"
                        width="530"
                        height="120"
                        loading="lazy"
                        class="h-14 w-auto"
                    />
                </a>
                <p class="px-5 pb-6 text-center text-sm text-smoke">
                    entwickelt mit ❤️ von
                    <a
                        href="https://korbitsch.at"
                        target="_blank"
                        rel="noopener"
                        class="underline underline-offset-4 hover:text-blaze"
                        >Ing. Lukas Korbitsch</a
                    >
                </p>
            </div>
        </footer>

        <CookieBanner />
        <OfflineNotice />
    </div>
</template>

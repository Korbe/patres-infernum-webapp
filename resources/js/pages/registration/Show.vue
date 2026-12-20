<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/components/site/PageHeader.vue';
import RegistrationForm from '@/components/site/RegistrationForm.vue';
import { useClub } from '@/composables/useClub';
import { formatDateTime, formatDay, formatTime, lines } from '@/lib/format';
import { show } from '@/routes/registration';
import type { HostedRun, Option } from '@/types';

defineProps<{
    run: HostedRun | null;
    otherRuns: HostedRun[];
    arrivals: Option[];
    counterInvitations: Option[];
}>();

const club = useClub();
</script>

<template>
    <Head :title="run ? `Anmeldung ${run.title}` : 'Laufanmeldung'" />

    <template v-if="run">
        <PageHeader :title="run.title">
            <p class="mt-5 text-xl text-bone-light">
                {{
                    formatDateTime(run.takes_place_at, {
                        weekday: 'long',
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                    })
                }}, ab {{ formatTime(run.takes_place_at) }} Uhr
            </p>
            <p class="text-xl">{{ run.location }}</p>
            <a v-if="run.is_open" href="#formular" class="btn-ember mt-8"
                >Zum Anmeldeformular</a
            >
        </PageHeader>

        <div class="mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
            <p
                v-for="other in otherRuns"
                :key="other.id"
                class="mb-10 bg-ash p-5"
            >
                Auch offen:
                <Link :href="show(other.slug)" class="site-link"
                    >{{ other.title }} am
                    {{ formatDateTime(other.takes_place_at) }}</Link
                >
            </p>

            <div class="grid gap-14 lg:grid-cols-2 lg:gap-20">
                <section>
                    <h2 class="section-title">Laufanmeldung</h2>
                    <p
                        class="mt-5 max-w-prose text-lg leading-relaxed whitespace-pre-line"
                    >
                        {{ run.intro }}
                    </p>
                </section>
                <section>
                    <h2 class="section-title">Eckdaten zum Lauf</h2>
                    <ul class="mt-5">
                        <li
                            v-for="(item, index) in lines(run.info)"
                            :key="index"
                            class="border-t border-bone/15 py-3 leading-relaxed text-bone-light"
                        >
                            {{ item }}
                        </li>
                        <li
                            class="border-y border-bone/15 py-3 font-semibold text-blaze"
                        >
                            Anmeldeschluss:
                            {{ formatDay(run.registration_deadline) }}
                        </li>
                    </ul>
                </section>
            </div>

            <section id="formular" class="relative mt-20 scroll-mt-28">
                <RegistrationForm
                    v-if="run.is_open"
                    :run="run"
                    :arrivals="arrivals"
                    :counter-invitations="counterInvitations"
                    class="mx-auto max-w-3xl"
                />
                <div v-else class="bg-ash p-8 md:p-12">
                    <h2 class="section-title">Die Anmeldung ist geschlossen</h2>
                    <p class="mt-4 max-w-2xl text-lg leading-relaxed">
                        Für diesen Lauf nehmen wir keine Anmeldungen mehr an.
                        Wollt ihr nächstes Mal dabei sein, schreibt uns an
                        <a :href="`mailto:${club.email}`" class="site-link">{{
                            club.email
                        }}</a
                        >.
                    </p>
                </div>
            </section>
        </div>
    </template>

    <PageHeader
        v-else
        title="Laufanmeldung"
        lead="Zurzeit ist kein eigener Lauf geplant. Sobald es so weit ist, könnt ihr euren Verein hier anmelden."
    />
</template>

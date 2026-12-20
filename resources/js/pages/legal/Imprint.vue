<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/site/PageHeader.vue';
import { useClub } from '@/composables/useClub';

const club = useClub();
</script>

<template>
    <Head title="Impressum" />
    <PageHeader title="Impressum" />
    <div class="legal mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <p>
            Angaben laut § 5 E-Commerce-Gesetz und Offenlegung laut § 25
            Mediengesetz
        </p>
        <address
            class="mt-6 text-lg leading-relaxed text-bone-light not-italic"
        >
            <strong>{{ club.name }}</strong><br />
            Obmann {{ club.chair }}<br />
            {{ club.street }}<br />
            {{ club.city }}, {{ club.country }}
        </address>
        <p>
            E-Mail:
            <a :href="`mailto:${club.email}`" class="site-link">{{
                club.email
            }}</a
            ><br />
            Telefon: {{ club.phones.join(' oder ') }}<br />
            ZVR-Zahl: {{ club.zvr || 'wird ergänzt' }}
        </p>

        <h2>Grundlegende Richtung</h2>
        <p>
            Informationen über den Verein {{ club.name }}, seine Läufe,
            Ausstellungen und das Krampusbrauchtum.
        </p>

        <h2>Haftung</h2>
        <p>
            Wir erstellen die Inhalte dieser Seite sorgfältig, übernehmen aber
            keine Gewähr für Richtigkeit, Vollständigkeit und Aktualität. Für
            Inhalte verlinkter Seiten sind deren Betreiber verantwortlich.
            Werden uns Rechtsverletzungen bekannt, entfernen wir die
            betreffenden Inhalte oder Links umgehend.
        </p>

        <h2>Einsatz von KI</h2>
        <p>
            Teile dieser Seite, etwa Texte oder Bilder, können mit Hilfe von
            künstlicher Intelligenz erstellt worden sein.
        </p>

        <h2>Urheberrecht</h2>
        <p>
            Texte, Bilder und Logo dieser Seite sind urheberrechtlich geschützt.
            Eine Verwendung außerhalb der gesetzlichen Ausnahmen braucht unsere
            schriftliche Zustimmung.
        </p>
    </div>
</template>

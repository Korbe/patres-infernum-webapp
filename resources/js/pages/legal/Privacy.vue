<script setup lang="ts">
import PageHeader from '@/components/site/PageHeader.vue';
import { useClub } from '@/composables/useClub';
import { useConsent } from '@/composables/useConsent';

const club = useClub();
const { choice, reopen } = useConsent(club.value.analyticsId);
</script>

<template>
    <PageHeader title="Datenschutz" />
    <div class="legal mx-auto max-w-6xl px-5 py-14 md:px-8 md:py-20">
        <h2 class="!mt-0">Verantwortlich</h2>
        <p>
            {{ club.name }}, {{ club.chair }}, {{ club.street }},
            {{ club.city }},
            <a :href="`mailto:${club.email}`" class="site-link">{{
                club.email
            }}</a>
        </p>

        <h2>Besuch der Webseite</h2>
        <p>
            Beim Aufruf verarbeitet unser Hosting-Anbieter technisch notwendige
            Daten wie IP-Adresse, Zeitpunkt, Browser und aufgerufene Seite. Das
            ist nötig, um die Seite sicher auszuliefern (Art. 6 Abs. 1 lit. f
            DSGVO).
        </p>

        <p>
            Dein Browser speichert eine kleine Hinweisseite, die erscheint, wenn
            du offline bist. Sie enthält keine Daten über dich.
        </p>

        <h2>Besucherstatistik</h2>
        <p>
            Wir zählen selbst, wie oft unsere Seiten aufgerufen werden. Dafür
            speichern wir je Aufruf: Seite, Zeitpunkt, Herkunft (zum Beispiel
            Google oder Facebook), Land, Sprache, Geräteart, Browser und
            Betriebssystem. Cookies setzen wir dafür nicht, und die Daten
            bleiben auf unserem Server.
        </p>
        <p>
            Deine IP-Adresse speichern wir dabei nicht. Damit ein Besuch mit
            mehreren Seiten nur einmal zählt, bilden wir aus IP-Adresse und
            Browserkennung eine Prüfsumme mit einem Schlüssel, der jeden Tag neu
            erzeugt wird. Am nächsten Tag können wir dich nicht mehr
            wiedererkennen. Rechtsgrundlage ist unser Interesse, die Seite zu
            verbessern (Art. 6 Abs. 1 lit. f DSGVO). Nach 25 Monaten löschen wir
            die Daten. Sendet dein Browser „Do Not Track“ oder „Global Privacy
            Control“, zählen wir dich nicht.
        </p>

        <h2>Laufanmeldung</h2>
        <p>
            Wenn ihr euren Verein zu einem Lauf anmeldet, speichern wir die
            Angaben aus dem Formular, die Unterschrift und die hochgeladene
            Teilnehmerliste mit Namen und Geburtsdaten. Wir verwenden sie nur,
            um den Lauf zu organisieren (Art. 6 Abs. 1 lit. b und f DSGVO), und
            geben sie nicht an Dritte weiter, außer eine Behörde verlangt es.
            Die Teilnehmerlisten löschen wir, sobald der Lauf abgewickelt ist.
            Wer eine Liste hochlädt, informiert bitte die darauf genannten
            Personen, bei Kindern die Eltern.
        </p>

        <h2>Cookies</h2>
        <p>
            Wir setzen technisch notwendige Cookies, damit Formulare und Login
            sicher funktionieren. Deine Entscheidung im Cookie-Hinweis merkt
            sich dein Browser. Für beides ist keine Zustimmung nötig.
        </p>

        <h2>Google Analytics</h2>
        <p>
            Wenn du zustimmst, verwenden wir Google Analytics 4 der Google
            Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland.
            Google setzt dafür Cookies und wertet aus, welche Seiten besucht
            werden, mit welchem Gerät und ungefähr von wo. IP-Adressen werden
            dabei laut Google nicht gespeichert. Daten können auch in die USA
            übertragen werden. Rechtsgrundlage ist deine Einwilligung (Art. 6
            Abs. 1 lit. a DSGVO, § 165 Abs. 3 TKG 2021). Ohne Zustimmung wird
            Google Analytics nicht geladen. Mehr dazu in der
            <a
                href="https://policies.google.com/privacy?hl=de"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Datenschutzerklärung von Google</a
            >.
        </p>
        <p>
            Du kannst deine Entscheidung jederzeit ändern<template v-if="choice"
                >. Zurzeit hast du Google Analytics
                {{
                    choice === 'accepted' ? 'akzeptiert' : 'abgelehnt'
                }}</template
            >.
        </p>
        <button type="button" class="btn-bone mt-4" @click="reopen">
            Cookie-Einstellungen öffnen
        </button>

        <h2>Facebook und Instagram</h2>
        <p>
            Wir haben eine Seite auf Facebook und ein Profil auf Instagram.
            Anbieter ist die Meta Platforms Ireland Limited, Merrion Road,
            Dublin 4, D04 X2K5, Irland.
        </p>
        <p>
            Auf dieser Webseite verlinken wir nur auf unsere Profile. Es werden
            keine Inhalte von Meta eingebunden. Daten gehen erst an Meta, wenn
            du einen Link anklickst.
        </p>
        <p>
            Wenn du unsere Profile besuchst, verarbeitet Meta deine Daten, zum
            Beispiel IP-Adresse, Gerät und was du dir ansiehst oder likest. Das
            gilt auch, wenn du dort kein Konto hast. Meta setzt dafür Cookies
            und kann Daten in die USA übertragen. Meta stützt sich dabei auf den
            Angemessenheitsbeschluss der EU-Kommission (EU-US Data Privacy
            Framework).
        </p>
        <p>
            Meta stellt uns daraus anonyme Statistiken zur Verfügung, zum
            Beispiel wie viele Personen unsere Beiträge gesehen haben. Wir
            erfahren dabei nicht, wer du bist. Für diese Statistiken sind wir
            gemeinsam mit Meta verantwortlich (Art. 26 DSGVO). Meta hat dafür
            die Hauptverantwortung übernommen, regelt das in der
            <a
                href="https://www.facebook.com/legal/terms/page_controller_addendum"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Vereinbarung zur gemeinsamen Verantwortung</a
            >
            und erklärt die
            <a
                href="https://www.facebook.com/legal/terms/information_about_page_insights_data"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Daten für die Statistiken</a
            >. Rechtsgrundlage ist unser Interesse, den Verein bekannt zu machen
            und mit euch in Kontakt zu bleiben (Art. 6 Abs. 1 lit. f DSGVO).
        </p>
        <p>
            Deine Rechte kannst du am einfachsten direkt bei Meta geltend
            machen, weil nur Meta auf die Daten zugreifen kann. Du kannst dich
            aber auch an uns wenden, wir leiten deine Anfrage weiter. Mehr dazu
            in der
            <a
                href="https://www.facebook.com/privacy/policy"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Datenschutzrichtlinie von Facebook</a
            >
            und der
            <a
                href="https://privacycenter.instagram.com/policy"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >Datenschutzrichtlinie von Instagram</a
            >.
        </p>

        <h2>Deine Rechte</h2>
        <p>
            Du hast das Recht auf Auskunft, Berichtigung, Löschung,
            Einschränkung, Datenübertragbarkeit und Widerspruch. Eine
            Einwilligung kannst du jederzeit widerrufen. Schreib uns dafür eine
            E-Mail. Du kannst dich auch bei der
            <a
                href="https://www.dsb.gv.at"
                target="_blank"
                rel="noopener noreferrer"
                class="site-link"
                >österreichischen Datenschutzbehörde</a
            >
            beschweren.
        </p>
    </div>
</template>

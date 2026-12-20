<?php

namespace Database\Seeders;

use App\Enums\EventType;
use App\Models\Event;
use App\Models\HostedRun;
use App\Models\Post;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::query()->doesntExist()) {
            $this->seedEvents();
        }

        if (Post::query()->doesntExist()) {
            $this->seedPosts();
        }

        if (HostedRun::query()->doesntExist()) {
            $this->seedHostedRun();
        }
    }

    private function seedEvents(): void
    {
        $runs = [
            '2026-11-07' => 'Jakling',
            '2026-11-13' => 'Ebenthal',
            '2026-11-14' => 'Althofen & Lind ob Velden',
            '2026-11-20' => 'Potocnik Villach',
            '2026-11-21' => 'Lendorf',
            '2026-11-22' => 'Griffen',
            '2026-11-27' => 'Villach Stadt',
            '2026-11-28' => 'Spittal a.d. Drau',
            '2026-11-29' => 'Moosburg',
            '2026-12-04' => 'Feldkirchen',
            '2026-12-05' => 'Radenthein / Völkermarkt Stadt',
            '2026-12-08' => 'Pontebba (Italien)',
            '2026-12-30' => 'Hochrindl',
        ];

        foreach ($runs as $date => $title) {
            Event::query()->create(['title' => $title, 'type' => EventType::Run, 'starts_on' => $date]);
        }

        Event::query()->create([
            'title' => '6. Ossiacher Höllennacht',
            'type' => EventType::Run,
            'starts_on' => '2026-12-12',
            'starts_at' => '18:00',
            'location' => 'Gemeindeamt, 9570 Ossiach',
            'is_own' => true,
        ]);

        $exhibitions = [
            ['2026-09-18', '2026-09-20', 'Hartberg'],
            ['2026-10-03', '2026-10-04', 'Seiersberg'],
            ['2026-10-10', '2026-10-11', 'Baden bei Wien'],
            ['2026-10-24', '2026-10-25', 'Burg Spielberg'],
        ];

        foreach ($exhibitions as [$start, $end, $title]) {
            Event::query()->create([
                'title' => $title, 'type' => EventType::Exhibition, 'starts_on' => $start, 'ends_on' => $end,
            ]);
        }

        Event::query()->create([
            'title' => 'Eigene Ausstellung',
            'type' => EventType::Exhibition,
            'starts_on' => '2026-10-30',
            'ends_on' => '2026-11-01',
            'location' => 'Stadtsaal Radenthein',
            'is_own' => true,
        ]);
    }

    private function seedPosts(): void
    {
        Post::query()->create([
            'title' => '5. Ossiacher Höllennacht',
            'slug' => '5-ossiacher-hoellennacht',
            'published_at' => '2025-01-13 12:00:00',
        ]);

        Post::query()->create([
            'title' => 'Patres Infernum sagt Danke!',
            'slug' => 'patres-infernum-sagt-danke',
            'published_at' => '2026-11-18 12:00:00',
            'body' => <<<'TXT'
                Dieses Jahr waren wir wieder auf vier auswärtigen Ausstellungen unterwegs und möchten uns ganz herzlich bei den Gastgebern bedanken!

                Ringkogel Pass Hartberg
                Seiersberger Höll‘ Buam
                Mephistos Höllenfürsten
                Die Fürsten der Hölle

                Es war uns eine Ehre, bei euch zu Gast gewesen sein zu dürfen!
                TXT,
        ]);

        Post::query()->create([
            'title' => '6. Ossiacher Höllennacht',
            'slug' => '6-ossiacher-hoellennacht',
            'published_at' => '2026-11-18 13:00:00',
            'body' => <<<'TXT'
                Wir laden euch ein zur 6. Ossiacher Höllennacht!

                Am 12.12.2026 ab 18:00 Uhr am Gemeindeamt in Ossiach geht es wieder heiß her, mit großer Aftershowparty und gigantischer Spendenaktion für Lautstark gegen Krebs Österreich!

                Seid dabei, wenn die Nacht dem Feuer weicht! Wir freuen uns auf euch!
                TXT,
        ]);
    }

    private function seedHostedRun(): void
    {
        HostedRun::query()->create([
            'title' => '6. Ossiacher Höllennacht',
            'slug' => '6-ossiacher-hoellennacht',
            'takes_place_at' => '2026-12-12 18:00:00',
            'location' => 'Gemeindeamt, 9570 Ossiach',
            'registration_deadline' => '2026-06-30',
            'registration_enabled' => true,
            'intro' => <<<'TXT'
                Herzlich willkommen beim Anmeldeformular zur 6. Ossiacher Höllennacht. Auch dieses Jahr findet der Lauf beim Gemeindeamt in 9570 Ossiach statt.

                Die Anmeldung ist leider kein fixer Startplatz, da wir mehr Anmeldungen und Nachfragen haben, als wir aufnehmen können. Danke für euer Verständnis.

                Mit teuflischen Grüßen
                Patres Infernum
                TXT,
            'info' => <<<'TXT'
                Treffpunkt der Gruppen ab 13 Uhr.
                Die Obmann-Besprechung findet um 16.30 Uhr statt.
                Mit der Aufstellung der Gruppen beginnen wir um ca. 17.45 Uhr.
                Die Laufstrecke wird mit einem Kessel (Gemeindeamt Ossiach) gestartet und geht dann in eine Strecke über, mit Kinderzone und „Trau dich“-Zone.
                Bengalfackeln und Rauch sowie Feuerspucken sind erlaubt, allerdings nur Produkte aus Österreich.
                Nach dem Lauf findet die After-Show-Party statt. Für das leibliche Wohl ist bestens gesorgt.
                Wer eine Unterkunft benötigt, bitte rechtzeitig bekannt geben! Es werden dann Vorschläge gebracht.
                Große Spendenaktion für Lautstark gegen Krebs Österreich.
                Vorsicht, die Anmeldung ist keine fixe Zusage! Fixe Gruppen bekommen eine E-Mail.
                TXT,
            'terms' => <<<'TXT'
                Absolutes Betäubungs-, Alkohol- und Rauschmittelverbot vor und während des Laufes. Bei Nichteinhaltung ist die Teilnahme untersagt.
                Für Unfälle und etwaige Beschädigungen jeglicher Art wird vom Veranstalter keine Haftung übernommen.
                Jede Gruppe erhält bei der Anmeldung eine Nummer, die sichtbar montiert werden muss!
                Das Beschmutzen von Zuschauern durch Mitwirkende (z. B. mit Ruß oder Schuhcreme usw.) ist untersagt.
                Schlagverbot bei Kindern, älteren und gebrechlichen Personen!
                Mit Bengalen, Feuerfackeln etc. ist vorsichtig zu hantieren, sowie ein Feuerlöscher mitzuführen.
                Den Anweisungen der Ordner und anderen öffentlichen Organen ist Folge zu leisten.
                Absolutes Latexverbot!! Ruten, Pferde- und Kuhschwänze sind erlaubt.
                Besonders verzichten wir auf tote Tierkadaver und dem Brauchtum nicht entsprechende Darstellungen.
                Bei Sachbeschädigungen aller Art im Bereich der Laufstrecke, der Umziehmöglichkeit und dergleichen haftet der Obmann der jeweiligen Gruppe und wird zur Anzeige gebracht.
                Sollten bei einer angemeldeten Gruppe Gruppenfremde mitlaufen, so haftet der Obmann der angemeldeten Gruppe. Bei Fehlverhalten werden die Gruppenfremden sowie auch die angemeldete Gruppe vom Lauf ausgeschlossen.
                Bei negativ ausfallendem Verhalten werden die Gruppen in Zukunft nicht mehr eingeladen.
                Für Diebstahl oder Beschädigungen der Ausrüstung wird vom Veranstalter keine Haftung übernommen.
                Das Zünden von Pyrotechnik außerhalb des Laufgeländes und auf den Parkplätzen ist verboten und führt zum Ausschluss aus der Veranstaltung.
                Patres Infernum und die Gemeinde Ossiach übernehmen keinerlei Haftungen für die Veranstaltung.
                Die Gruppen sind bei der Veranstaltung nicht versichert.
                Der Obmann und dessen Stellvertreter müssen dafür Sorge tragen, dass die Teilnahmebedingungen eingehalten werden.
                TXT,
        ]);
    }
}

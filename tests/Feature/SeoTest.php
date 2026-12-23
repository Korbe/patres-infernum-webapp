<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\HostedRun;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_names_krampus_and_feldkirchen_for_search_engines(): void
    {
        Event::factory()->create(['title' => 'Hochrindl', 'starts_on' => today()->addWeek(), 'starts_at' => '18:00']);

        $this->get('/')->assertOk()
            ->assertSee('<title data-inertia="title">Krampusgruppe aus Feldkirchen in Kärnten - Patres Infernum</title>', false)
            ->assertSee('name="description" content="Patres Infernum ist eine Krampusgruppe aus Feldkirchen in Kärnten.', false)
            ->assertSee('<link data-inertia="canonical" rel="canonical" href="'.url('/').'">', false)
            ->assertSee('property="og:title" content="Krampusgruppe aus Feldkirchen in Kärnten - Patres Infernum"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"name":"Krampuslauf Hochrindl"', false)
            ->assertDontSee('name="robots"', false);

        $home = file_get_contents(resource_path('js/pages/Home.vue'));
        $this->assertStringContainsString('Krampusgruppe aus Feldkirchen in Kärnten', (string) $home);
        $this->assertStringContainsString('Perchtenläufen', (string) $home);
    }

    public function test_every_public_page_has_its_own_title_and_description(): void
    {
        $post = Post::factory()->create(['title' => 'Saisonstart', 'body' => 'Heuer laufen wir in Feldkirchen.']);
        $run = HostedRun::factory()->create(['title' => 'Höllennacht']);

        $pages = [
            '/termine' => 'Termine', '/mitglieder' => 'Mitglieder', '/galerie' => 'Galerie', '/news' => 'News',
            '/impressum' => 'Impressum', '/datenschutz' => 'Datenschutz',
            "/news/{$post->slug}" => 'Saisonstart', '/laufanmeldung' => 'Anmeldung Höllennacht',
        ];

        foreach ($pages as $url => $title) {
            $this->get($url)->assertOk()
                ->assertSee("<title data-inertia=\"title\">{$title} - Patres Infernum</title>", false)
                ->assertSee('name="description"', false);
        }

        $this->get("/news/{$post->slug}")
            ->assertSee('content="Heuer laufen wir in Feldkirchen."', false)
            ->assertSee('"@type":"NewsArticle"', false);

        // Die allgemeine Anmeldeseite verweist auf die Seite des Laufs, damit es keinen doppelten Inhalt gibt.
        $this->get('/laufanmeldung')->assertSee('rel="canonical" href="'.route('registration.show', $run).'"', false);
    }

    public function test_private_pages_are_not_indexed(): void
    {
        $this->get('/login')->assertSee('<meta data-inertia="robots" name="robots" content="noindex, nofollow">', false);
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertSee('content="noindex, nofollow"', false);

        $run = HostedRun::factory()->create();
        $this->get(route('registration.thanks', $run))->assertSee('name="robots" content="noindex"', false);
    }

    public function test_content_from_the_admin_cannot_break_out_of_the_head(): void
    {
        $post = Post::factory()->create(['title' => '</script><script>alert(1)</script>"><b>', 'body' => '<img src=x onerror=alert(1)>']);

        $this->get("/news/{$post->slug}")->assertOk()
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('"><b>', false)
            ->assertDontSee('<img src=x', false);
    }

    public function test_the_sitemap_lists_public_pages_and_published_news_only(): void
    {
        $live = Post::factory()->create();
        $draft = Post::factory()->create(['published_at' => null]);
        $run = HostedRun::factory()->create();

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('events').'</loc>', false)
            ->assertSee('<loc>'.route('news.show', $live).'</loc>', false)
            ->assertSee('<loc>'.route('registration.show', $run).'</loc>', false)
            ->assertDontSee($draft->slug)
            ->assertDontSee('/admin');
    }

    public function test_a_finished_run_is_listed_with_its_own_address(): void
    {
        $run = HostedRun::factory()->create(['takes_place_at' => now()->subWeek(), 'registration_deadline' => today()->subMonth()]);

        $this->get('/sitemap.xml')
            ->assertSee('<loc>'.route('registration.show', $run).'</loc>', false)
            ->assertDontSee('<loc>'.route('registration.current').'</loc>', false);
    }

    public function test_the_canonical_address_is_clean(): void
    {
        $this->get('/termine?utm_source=facebook')->assertSee('rel="canonical" href="'.route('events').'"', false);
        $this->get('/news?page=2&utm_source=facebook')->assertSee('rel="canonical" href="'.route('news.index').'?page=2"', false);
    }

    public function test_events_carry_image_and_the_club_an_international_phone_number(): void
    {
        Event::factory()->create(['starts_on' => today()->addWeek()]);

        $this->get('/termine')
            ->assertSee('"telephone":"+4367762520991"', false)
            ->assertSee('"@type":"Event"', false)
            ->assertSee('"image":"'.asset('images/og.jpg').'","startDate"', false);
    }

    public function test_missing_pages_get_a_german_error_page_with_a_way_back(): void
    {
        $this->get('/gibtsnicht')->assertNotFound()
            ->assertSee('Seite nicht gefunden')
            ->assertSee('href="/"', false)
            ->assertDontSee('Not Found');
    }

    public function test_robots_txt_points_to_the_sitemap_and_keeps_the_admin_area_out(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'))
            ->assertSee('Disallow: /admin/');
    }

    public function test_llms_txt_describes_the_club_with_current_dates(): void
    {
        Event::factory()->create(['title' => 'Hochrindl', 'starts_on' => today()->addWeek(), 'starts_at' => '18:00', 'location' => 'Hochrindl Alm']);
        Event::factory()->create(['title' => 'Vorbei', 'starts_on' => today()->subWeek()]);
        $run = HostedRun::factory()->create(['title' => 'Höllennacht']);
        $post = Post::factory()->create(['title' => 'Saisonstart']);

        $this->get('/llms.txt')->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Patres Infernum')
            ->assertSee('Krampusgruppe aus Feldkirchen in Kärnten')
            ->assertSee('ZVR-Zahl: 1120003504')
            ->assertSee(', 18:00 Uhr: Hochrindl (Lauf), Hochrindl Alm')
            ->assertDontSee('Vorbei')
            ->assertSee('## Unser eigener Lauf: Höllennacht')
            ->assertSee(route('registration.show', $run))
            ->assertSee('[Saisonstart]('.route('news.show', $post).')');
    }
}

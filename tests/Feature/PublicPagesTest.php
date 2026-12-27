<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\HostedRun;
use App\Models\Member;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'Startseite' => ['/', 'Home'],
            'Termine' => ['/termine', 'Events'],
            'Mitglieder' => ['/mitglieder', 'Members'],
            'Galerie' => ['/galerie', 'Gallery'],
            'News' => ['/news', 'news/Index'],
            'Laufanmeldung' => ['/laufanmeldung', 'registration/Show'],
            'Impressum' => ['/impressum', 'legal/Imprint'],
            'Datenschutz' => ['/datenschutz', 'legal/Privacy'],
        ];
    }

    #[DataProvider('pages')]
    public function test_pages_work_with_an_empty_database(string $url, string $component): void
    {
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component));
    }

    #[DataProvider('pages')]
    public function test_pages_work_with_content(string $url, string $component): void
    {
        Event::factory()->create();
        Event::factory()->create(['starts_on' => today()->subWeek()]);
        Post::factory()->create();
        Member::factory()->create();
        HostedRun::factory()->create();
        GalleryImage::query()->create(['image_path' => 'gallery/a.webp', 'thumb_path' => 'gallery/a-thumb.webp', 'width' => 1200, 'height' => 800]);

        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component));
    }

    public function test_home_fills_up_with_past_events_at_the_end_of_the_season(): void
    {
        $this->travelTo('2026-12-19 12:00');
        Event::factory()->create(['title' => 'Hochrindl', 'starts_on' => '2026-12-30']);
        Event::factory()->create(['title' => 'Höllennacht', 'starts_on' => '2026-12-12']);
        Event::factory()->count(5)->create(['starts_on' => '2026-11-20']);
        Post::factory()->count(4)->create();
        HostedRun::factory()->create(['registration_enabled' => false]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->has('upcoming', 1)
            ->where('upcoming.0.title', 'Hochrindl')
            ->has('recent', 5)
            ->where('recent.0.title', 'Höllennacht')
            ->where('season', 2026)
            ->has('posts', 3)
            ->where('run.is_open', false));
    }

    public function test_the_deadline_is_sent_as_a_plain_date_without_timezone_shift(): void
    {
        HostedRun::factory()->create(['registration_deadline' => '2027-06-30', 'takes_place_at' => '2027-12-11 18:00']);

        foreach (['/', '/laufanmeldung'] as $url) {
            $this->get($url)->assertInertia(fn (Assert $page) => $page->where('run.registration_deadline', '2027-06-30'));
        }
    }

    public function test_a_multi_day_event_stays_upcoming_until_its_last_day(): void
    {
        Event::factory()->create(['starts_on' => today()->subDay(), 'ends_on' => today()]);
        Event::factory()->create(['starts_on' => today()->subDays(3), 'ends_on' => today()->subDay()]);

        $this->get('/termine')->assertInertia(fn (Assert $page) => $page->has('upcoming', 1)->has('past', 1));
    }

    public function test_members_are_sorted(): void
    {
        Member::factory()->create(['name' => 'Zweiter', 'sort_order' => 20]);
        Member::factory()->create(['name' => 'Erster', 'sort_order' => 10]);

        $this->get('/mitglieder')->assertInertia(fn (Assert $page) => $page->where('members.0.name', 'Erster'));
    }

    public function test_members_without_a_thumbnail_show_the_full_image(): void
    {
        Member::factory()->create(['image_path' => 'members/alt.webp']);

        $this->get('/mitglieder')->assertInertia(fn (Assert $page) => $page
            ->where('members.0.thumb_url', Storage::disk('public')->url('members/alt.webp')));
    }

    public function test_drafts_and_scheduled_posts_are_hidden_from_guests(): void
    {
        $draft = Post::factory()->create(['published_at' => null]);
        $scheduled = Post::factory()->create(['published_at' => now()->addDay()]);
        $live = Post::factory()->create();

        $this->get('/news')->assertInertia(fn (Assert $page) => $page->has('posts.data', 1));
        $this->get("/news/{$live->slug}")->assertOk();
        $this->get("/news/{$draft->slug}")->assertNotFound();
        $this->get("/news/{$scheduled->slug}")->assertNotFound();

        $this->actingAs(User::factory()->create())->get("/news/{$draft->slug}")->assertOk();
    }

    public function test_registration_page_prefers_an_open_run(): void
    {
        HostedRun::factory()->create(['title' => 'Alt', 'takes_place_at' => now()->subMonth(), 'registration_deadline' => today()->subMonths(3)]);
        HostedRun::factory()->create(['title' => 'Neu']);

        $this->get('/laufanmeldung')->assertInertia(fn (Assert $page) => $page->where('run.title', 'Neu')->where('run.is_open', true));
    }

    public function test_the_old_gallery_address_still_works(): void
    {
        $this->get('/gallerie')->assertRedirect('/galerie');
    }
}

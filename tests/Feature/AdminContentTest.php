<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\HostedRun;
use App\Models\Member;
use App\Models\Post;
use App\Models\RunRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_every_admin_route_requires_a_login(): void
    {
        $routes = collect(Route::getRoutes())->filter(fn ($route) => str_starts_with((string) $route->getName(), 'admin.'));

        $this->assertGreaterThan(25, $routes->count());
        $routes->each(fn ($route) => $this->assertContains('auth', $route->gatherMiddleware(), $route->uri()));
    }

    public function test_registration_and_two_factor_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->assertFalse(Route::has('two-factor.login'));
        $this->assertFalse(Route::has('two-factor.enable'));
    }

    public function test_admin_pages_render(): void
    {
        $this->seed();
        $this->actingAs(User::query()->firstOrFail());
        $registration = RunRegistration::factory()->create();

        foreach (['events', 'members', 'posts', 'runs'] as $resource) {
            $this->get(route("admin.{$resource}.index"))->assertOk();
            $this->get(route("admin.{$resource}.create"))->assertOk();
        }

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('admin.gallery.index'))->assertOk();
        $this->get(route('admin.events.edit', Event::query()->firstOrFail()))->assertOk();
        $this->get(route('admin.posts.edit', Post::query()->firstOrFail()))->assertOk();
        $this->get(route('admin.runs.edit', HostedRun::query()->firstOrFail()))->assertOk();
        $this->get(route('admin.members.edit', Member::factory()->create()))->assertOk();
        $this->get(route('admin.registrations.index'))->assertOk();
        $this->get(route('admin.registrations.show', $registration))->assertOk();
    }

    public function test_events_crud(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['title' => 'Villach', 'type' => 'lauf', 'starts_on' => '2027-11-26', 'ends_on' => '', 'starts_at' => '18:00', 'location' => '', 'description' => '', 'is_own' => false];

        $this->post(route('admin.events.store'), $data)->assertSessionHasNoErrors();
        $event = Event::query()->sole();
        $this->assertSame('2027-11-26', $event->starts_on->toDateString());

        $this->put(route('admin.events.update', $event), [...$data, 'title' => 'Spittal'])->assertSessionHasNoErrors();
        $this->assertSame('Spittal', $event->refresh()->title);

        $this->put(route('admin.events.update', $event), [...$data, 'ends_on' => '2027-11-25'])->assertSessionHasErrors('ends_on');

        $this->delete(route('admin.events.destroy', $event));
        $this->assertModelMissing($event);
    }

    public function test_members_crud_with_image(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.members.store'), [
            'name' => 'Max', 'role' => 'Läufer', 'image' => UploadedFile::fake()->image('max.jpg', 2000, 3000),
        ])->assertSessionHasNoErrors();

        $member = Member::query()->sole();
        $first = (string) $member->image_path;
        Storage::disk('public')->assertExists($first);
        $this->assertStringEndsWith('.webp', $first);

        $this->put(route('admin.members.update', $member), [
            'name' => 'Max', 'role' => 'Obmann', 'image' => UploadedFile::fake()->image('neu.png', 300, 300),
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($first);

        $this->put(route('admin.members.update', $member), ['name' => 'Max', 'role' => 'Obmann', 'remove_image' => true]);
        $this->assertNull($member->refresh()->image_path);
        $this->assertSame([], Storage::disk('public')->allFiles('members'));

        $this->delete(route('admin.members.destroy', $member));
        $this->assertModelMissing($member);
    }

    public function test_members_can_be_reordered(): void
    {
        $this->put(route('admin.members.reorder'), ['ids' => [1]])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());

        foreach (['Anna', 'Bernd', 'Clara', 'Doris'] as $name) {
            $this->post(route('admin.members.store'), ['name' => $name, 'role' => 'Läufer'])->assertSessionHasNoErrors();
        }

        $names = fn () => Member::query()->orderBy('sort_order')->pluck('name')->all();
        $id = Member::query()->pluck('id', 'name');
        $this->assertSame(['Anna', 'Bernd', 'Clara', 'Doris'], $names());

        // Doris fehlt absichtlich: Sie wurde angelegt, während die Seite schon offen war.
        $this->put(route('admin.members.reorder'), ['ids' => [$id['Clara'], $id['Anna'], $id['Bernd']]])
            ->assertRedirect(route('admin.members.index'));
        $this->assertSame(['Clara', 'Anna', 'Bernd', 'Doris'], $names());

        $this->put(route('admin.members.reorder'), ['ids' => [$id['Anna'], $id['Anna']]])->assertSessionHasErrors();
        $this->put(route('admin.members.reorder'), ['ids' => [99999]])->assertSessionHasErrors();
        $this->assertSame(['Clara', 'Anna', 'Bernd', 'Doris'], $names());
    }

    public function test_posts_get_unique_slugs_that_survive_renaming(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['title' => 'Höllennacht', 'body' => 'Text', 'published_at' => '2026-12-01T10:00'];

        $this->post(route('admin.posts.store'), $data)->assertSessionHasNoErrors();
        $this->post(route('admin.posts.store'), $data)->assertSessionHasNoErrors();
        $this->assertSame(['hoellennacht', 'hoellennacht-2'], Post::query()->orderBy('id')->pluck('slug')->all());

        $post = Post::query()->firstOrFail();
        $this->put(route('admin.posts.update', $post), [...$data, 'title' => 'Anders']);
        $this->assertSame('hoellennacht', $post->refresh()->slug);

        $this->delete(route('admin.posts.destroy', $post));
        $this->assertModelMissing($post);
    }

    public function test_gallery_upload_caption_and_delete(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.gallery.store'), ['image' => UploadedFile::fake()->image('lauf.jpg', 4000, 2000)])->assertSessionHasNoErrors();
        $image = GalleryImage::query()->sole();
        $this->assertSame([1920, 960], [$image->width, $image->height]);
        Storage::disk('public')->assertExists([$image->image_path, $image->thumb_path]);

        $this->put(route('admin.gallery.update', $image), ['caption' => 'Villach 2026']);
        $this->assertSame('Villach 2026', $image->refresh()->caption);

        $this->delete(route('admin.gallery.destroy', $image));
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->post(route('admin.gallery.store'), ['image' => UploadedFile::fake()->create('virus.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('image');
    }

    public function test_gallery_images_can_be_reordered(): void
    {
        $this->put(route('admin.gallery.reorder'), ['ids' => [1]])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());

        $upload = function (): int {
            $this->post(route('admin.gallery.store'), ['image' => UploadedFile::fake()->image('lauf.jpg', 40, 20)])->assertSessionHasNoErrors();

            return (int) GalleryImage::query()->max('id');
        };
        $shown = fn () => array_column($this->get('/gallerie')->inertiaProps('images'), 'id');

        [$a, $b, $c] = [$upload(), $upload(), $upload()];
        $this->assertSame([$c, $b, $a], $shown());

        $this->put(route('admin.gallery.reorder'), ['ids' => [$a, $c, $b]])->assertRedirect(route('admin.gallery.index'));
        $this->assertSame([$a, $c, $b], $shown());

        // Neue Bilder kommen nach vorne, auch wenn eine noch offene Seite sie nicht kennt.
        $d = $upload();
        $this->assertSame([$d, $a, $c, $b], $shown());
        $this->put(route('admin.gallery.reorder'), ['ids' => [$b, $a, $c]])->assertSessionHasNoErrors();
        $this->assertSame([$d, $b, $a, $c], $shown());

        $this->put(route('admin.gallery.reorder'), ['ids' => [$a, $a]])->assertSessionHasErrors();
    }

    public function test_hosted_runs_crud(): void
    {
        $this->actingAs(User::factory()->create());
        $data = [
            'title' => '7. Ossiacher Höllennacht', 'takes_place_at' => '2027-12-11T18:00', 'location' => 'Ossiach',
            'registration_deadline' => '2027-06-30', 'registration_enabled' => true, 'intro' => 'a', 'info' => 'b', 'terms' => 'c',
        ];

        $this->post(route('admin.runs.store'), $data)->assertSessionHasNoErrors();
        $run = HostedRun::query()->sole();
        $this->assertSame('7-ossiacher-hoellennacht', $run->slug);

        $this->put(route('admin.runs.update', $run), [...$data, 'registration_deadline' => '2027-12-12'])->assertSessionHasErrors('registration_deadline');
        $this->delete(route('admin.runs.destroy', $run));
        $this->assertModelMissing($run);
    }

    public function test_seeder_creates_a_working_admin_and_keeps_a_changed_password(): void
    {
        $this->seed();
        $this->post(route('login.store'), ['email' => 'info@korbitsch.at', 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->sole();
        $user->update(['password' => 'geaendert-12345']);
        $hash = $user->refresh()->password;
        $this->seed();

        $this->assertSame($hash, $user->refresh()->password);
        $this->assertSame(19, Event::query()->count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Services\Statistics\CountryLookup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    private const IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1';

    private const WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

    private const IPAD = 'Mozilla/5.0 (iPad; CPU OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1';

    /**
     * @param  array<string, string>  $headers
     */
    private function visit(string $url, string $agent = self::IPHONE, array $headers = []): void
    {
        $this->get($url, ['User-Agent' => $agent, 'Accept-Language' => 'de-AT,de;q=0.9', ...$headers]);
    }

    public function test_a_visit_is_recorded_without_personal_data(): void
    {
        $this->mock(CountryLookup::class)->shouldReceive('code')->with('127.0.0.1')->andReturn('AT');

        $this->visit('/termine?geheim=1', headers: ['Referer' => 'https://l.facebook.com/l.php?u=abc']);
        $this->visit('/news', headers: ['Referer' => url('/termine')]);

        $rows = DB::table('page_views')->orderBy('id')->get();
        $this->assertCount(2, $rows);
        $this->assertSame(
            ['/termine', 1, 'Facebook', 'AT', 'de-AT', 'Smartphone', 'Mobile Safari', 'iOS'],
            [$rows[0]->path, (int) $rows[0]->is_entry, $rows[0]->source, $rows[0]->country, $rows[0]->language, $rows[0]->device, $rows[0]->browser, $rows[0]->os],
        );
        $this->assertSame(['/news', 0, null], [$rows[1]->path, (int) $rows[1]->is_entry, $rows[1]->source]);
        $this->assertSame($rows[0]->visitor, $rows[1]->visitor);
        $this->assertStringNotContainsString('127.0.0.1', (string) json_encode($rows));
        $this->assertStringNotContainsString('geheim', (string) json_encode($rows));
    }

    public function test_reloading_does_not_count_as_another_visit(): void
    {
        $this->visit('/', headers: ['Referer' => 'https://www.google.at/']);
        $this->visit('/', headers: ['Referer' => 'https://www.google.at/']);
        $this->visit('/termine');
        $this->visit('/', headers: ['Referer' => 'https://www.instagram.com/']);

        $this->assertSame(['Google', 'Instagram'], DB::table('page_views')->where('is_entry', true)->orderBy('id')->pluck('source')->all());
        $this->assertDatabaseCount('page_views', 4);
    }

    public function test_visitors_cannot_be_recognized_on_the_next_day(): void
    {
        $this->visit('/');
        $salt = Cache::get('statistics-salt');
        $this->assertIsString($salt);
        $this->travelTo(now()->addDay());
        $this->visit('/');

        $this->assertSame(2, DB::table('page_views')->distinct()->count('visitor'));
        $this->assertNotSame($salt, Cache::get('statistics-salt'));
    }

    /**
     * @param  array<string, string>  $headers
     */
    #[DataProvider('ignored')]
    public function test_some_requests_are_not_counted(string $url, array $headers): void
    {
        $this->visit($url, headers: $headers);

        $this->assertDatabaseCount('page_views', 0);
    }

    /**
     * @return array<string, array{string, array<string, string>}>
     */
    public static function ignored(): array
    {
        return [
            'Googlebot' => ['/', ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)']],
            'Vorschau von Facebook' => ['/', ['User-Agent' => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)']],
            'ohne Browserkennung' => ['/', ['User-Agent' => '']],
            'Vorausladen' => ['/', ['Purpose' => 'prefetch']],
            'Do Not Track' => ['/', ['DNT' => '1']],
            'Global Privacy Control' => ['/', ['Sec-GPC' => '1']],
            'Seite fehlt' => ['/news/gibt-es-nicht', []],
            'Weiterleitung' => ['/gallerie', []],
            'Login' => ['/login', []],
        ];
    }

    public function test_admins_are_not_counted(): void
    {
        $this->actingAs(User::factory()->create());
        $this->visit('/');

        $this->assertDatabaseCount('page_views', 0);
    }

    #[DataProvider('sources')]
    public function test_sources_get_readable_names(string $url, string $referrer, string $agent, ?string $expected): void
    {
        $this->visit($url, $agent, $referrer ? ['Referer' => $referrer] : []);

        $this->assertDatabaseCount('page_views', 1);
        $this->assertSame($expected, DB::table('page_views')->value('source'));
    }

    /**
     * @return list<array{string, string, string, string|null}>
     */
    public static function sources(): array
    {
        return [
            ['/', '', self::WINDOWS, null],
            ['/', 'https://www.google.at/', self::WINDOWS, 'Google'],
            ['/', 'android-app://com.google.android.googlequicksearchbox/', self::WINDOWS, 'Google'],
            ['/', 'https://www.krampus-kaernten.at/links', self::WINDOWS, 'krampus-kaernten.at'],
            ['/', 'https://netflix.com/', self::WINDOWS, 'netflix.com'],
            ['/?utm_source=ig', '', self::WINDOWS, 'Instagram'],
            ['/?utm_source=flyer', 'https://www.google.at/', self::WINDOWS, 'Flyer'],
            ['/?fbclid=abc', '', self::WINDOWS, 'Facebook'],
            ['/', '', self::IPHONE.' Instagram 300.0', 'Instagram'],
            ['/?utm_source[]=x', '', self::WINDOWS, null],
        ];
    }

    public function test_a_failure_does_not_break_the_page(): void
    {
        $this->mock(CountryLookup::class)->shouldReceive('code')->once()->andThrow(new RuntimeException('kaputt'));

        $this->get('/', ['User-Agent' => self::WINDOWS])->assertOk();
    }

    public function test_the_report_adds_up(): void
    {
        Post::factory()->create(['slug' => 'danke', 'title' => 'Danke!', 'published_at' => '2026-12-01']);

        // Liegt im Zeitraum davor
        $this->travelTo('2026-12-08 10:00:00');
        $this->visit('/');
        $this->visit('/');
        $this->travelTo('2026-12-14 09:10:00');
        $this->visit('/');
        $this->travelTo('2026-12-16 15:30:00');
        $this->visit('/', headers: ['Referer' => 'https://www.google.at/']);
        $this->visit('/news/danke');
        $this->visit('/', self::WINDOWS);
        $this->visit('/termine', self::IPAD);
        $this->travelTo('2026-12-16 15:32:00');

        $this->get('/admin/statistik')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());

        $this->get('/admin/statistik?zeitraum=7-tage')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('period', '7-tage')
            ->where('report.totals', ['views' => 5, 'visitors' => 4, 'registrations' => 0])
            ->where('report.previous', ['views' => 2, 'visitors' => 1, 'registrations' => 0])
            ->where('report.online', 3)
            ->has('report.series', 7)
            ->where('report.series.0', ['key' => '2026-12-10', 'views' => 0, 'visitors' => 0])
            ->where('report.series.6', ['key' => '2026-12-16', 'views' => 4, 'visitors' => 3])
            ->where('report.heatmap.2.15', 4)
            ->where('report.heatmap.0.9', 1)
            ->where('report.pages.items.0', ['key' => '/', 'label' => 'Startseite', 'value' => 3])
            ->where('report.pages.items.1.label', 'News: Danke!')
            ->where('report.sources.items.0', ['key' => null, 'label' => null, 'value' => 3])
            ->where('report.sources.items.1', ['key' => 'Google', 'label' => null, 'value' => 1])
            ->where('report.devices.items.0', ['key' => 'Smartphone', 'label' => null, 'value' => 2]));

        $this->get('/admin/statistik?zeitraum=heute')->assertInertia(fn (Assert $page) => $page
            ->has('report.series', 16)
            ->where('report.series.15', ['key' => '15', 'views' => 4, 'visitors' => 3]));
        $this->get('/admin/statistik?zeitraum=12-monate')->assertInertia(fn (Assert $page) => $page
            ->has('report.series', 12)
            ->where('report.series.0.key', '2026-01')
            ->where('report.series.11', ['key' => '2026-12', 'views' => 7, 'visitors' => 5]));
        $this->get('/admin/statistik?zeitraum=unsinn')->assertInertia(fn (Assert $page) => $page
            ->where('period', '30-tage')
            ->has('report.series', 30));
    }

    public function test_a_broken_country_download_changes_nothing(): void
    {
        $storage = sys_get_temp_dir().'/patres-'.uniqid();
        $this->app->useStoragePath($storage);
        File::ensureDirectoryExists(dirname(CountryLookup::path()));
        File::put(CountryLookup::path(), 'alt');
        Http::preventStrayRequests();
        Http::fake(['download.db-ip.com/*' => Http::response('kein Archiv')]);

        $this->artisan('statistics:countries')->assertFailed();

        $this->assertSame('alt', File::get(CountryLookup::path()));
        $this->assertFileDoesNotExist(CountryLookup::path().'.neu');
        File::deleteDirectory($storage);
    }
}

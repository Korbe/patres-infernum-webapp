<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_manifest_is_linked_and_its_files_and_pages_exist(): void
    {
        $this->get('/')->assertOk()->assertSee('<link rel="manifest" href="/manifest.webmanifest">', false);

        $manifest = File::json(public_path('manifest.webmanifest'));

        foreach ($manifest['icons'] as $icon) {
            $size = getimagesize(public_path($icon['src']));
            $this->assertIsArray($size);
            $this->assertSame($icon['sizes'], $size[0].'x'.$size[1]);
        }

        foreach ($manifest['shortcuts'] as $shortcut) {
            $this->assertLessThan(400, $this->get($shortcut['url'])->getStatusCode(), $shortcut['url']);
        }
    }

    public function test_starting_the_installed_app_shows_up_in_the_statistics(): void
    {
        $manifest = File::json(public_path('manifest.webmanifest'));

        $this->get($manifest['start_url'], ['User-Agent' => 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36'])->assertOk();

        $this->assertSame('App', DB::table('page_views')->value('source'));
    }
}

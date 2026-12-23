<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HostedRun;
use App\Models\Post;
use App\Services\Seo;
use Illuminate\Http\Response;

/**
 * Dateien für Suchmaschinen und KI-Assistenten: sitemap.xml, robots.txt und llms.txt.
 * Werden bei jedem Aufruf neu erzeugt, damit neue News und Termine sofort drin sind.
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $pages = collect(['home', 'events', 'members', 'gallery', 'news.index', 'imprint', 'privacy'])
            ->map(fn (string $name) => ['loc' => route($name), 'lastmod' => null]);

        // Ohne kommenden Lauf zeigt /laufanmeldung den letzten, also gehört dessen Adresse in die Sitemap.
        $runs = HostedRun::query()->where('takes_place_at', '>', now())->orderBy('takes_place_at')->get();
        if ($runs->isEmpty() && $last = HostedRun::current()) {
            $runs->push($last);
        }
        $pages = $pages->concat($runs->isEmpty()
            ? [['loc' => route('registration.current'), 'lastmod' => null]]
            : $runs->map(fn (HostedRun $run) => ['loc' => route('registration.show', $run), 'lastmod' => $run->updated_at]));

        $posts = Post::query()->published()->get(['slug', 'updated_at']);
        $pages = $pages->concat($posts->map(fn (Post $post) => ['loc' => route('news.show', $post), 'lastmod' => $post->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($pages as $page) {
            $xml .= '  <url><loc>'.e($page['loc']).'</loc>'
                .($page['lastmod'] ? '<lastmod>'.$page['lastmod']->toDateString().'</lastmod>' : '')
                ."</url>\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $text = implode("\n", [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /dashboard',
            'Disallow: /settings/',
            'Disallow: /laufanmeldung/*/danke',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ]);

        return response($text, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $text = view('seo.llms', [
            'club' => config('club'),
            'tagline' => Seo::TAGLINE,
            'events' => Event::query()->upcoming()->orderBy('starts_on')->limit(15)->get(),
            'run' => HostedRun::current(),
            'posts' => Post::query()->published()->limit(5)->get(['title', 'slug', 'published_at']),
        ])->render();

        return response($text, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'X-Content-Type-Options' => 'nosniff']);
    }
}

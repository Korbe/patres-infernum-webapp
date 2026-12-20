<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HostedRun;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    private const EVENT_ROWS = 6;

    public function __invoke(): Response
    {
        $upcoming = Event::query()->upcoming()->orderBy('starts_on')->limit(self::EVENT_ROWS)->get();

        // Zum Saisonende wäre die Liste fast leer, daher mit den letzten Terminen auffüllen.
        $recent = Event::query()->past()->orderByDesc('starts_on')
            ->limit(self::EVENT_ROWS - $upcoming->count())->get();

        $latest = Event::query()->max('starts_on');

        return Inertia::render('Home', [
            'upcoming' => $upcoming,
            'recent' => $recent,
            'season' => $latest ? (int) substr((string) $latest, 0, 4) : now()->year,
            'posts' => Post::query()->published()->limit(3)->get(),
            'run' => HostedRun::current()?->makeHidden(['intro', 'info', 'terms']),
        ]);
    }
}

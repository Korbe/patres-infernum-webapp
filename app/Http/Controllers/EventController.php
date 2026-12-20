<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Events', [
            'upcoming' => Event::query()->upcoming()->orderBy('starts_on')->get(),
            'past' => Event::query()->past()->orderByDesc('starts_on')->get(),
        ]);
    }
}

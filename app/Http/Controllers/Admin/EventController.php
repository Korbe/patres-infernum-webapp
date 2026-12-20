<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/events/Index', [
            'upcoming' => Event::query()->upcoming()->orderBy('starts_on')->get(),
            'past' => Event::query()->past()->orderByDesc('starts_on')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/events/Form', ['event' => null]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::query()->create($request->validated());

        return $this->done('admin.events.index', 'Termin angelegt.');
    }

    public function edit(Event $event): Response
    {
        return Inertia::render('admin/events/Form', ['event' => $event]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return $this->done('admin.events.index', 'Termin gespeichert.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return $this->done('admin.events.index', 'Termin gelöscht.');
    }
}

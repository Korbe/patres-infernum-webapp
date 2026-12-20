<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HostedRunRequest;
use App\Models\HostedRun;
use App\Services\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class HostedRunController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/runs/Index', [
            'runs' => HostedRun::query()
                ->withCount([
                    'registrations',
                    'registrations as participant_lists_count' => fn ($query) => $query->whereNotNull('participant_list_path'),
                ])
                ->orderByDesc('takes_place_at')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/runs/Form', [
            'run' => null,
            // Texte des letzten Laufs als Vorlage, sie ändern sich von Jahr zu Jahr kaum.
            'template' => HostedRun::query()->orderByDesc('takes_place_at')->first(['location', 'intro', 'info', 'terms']),
        ]);
    }

    public function store(HostedRunRequest $request): RedirectResponse
    {
        HostedRun::query()->create([
            ...$request->validated(),
            'slug' => UniqueSlug::for(HostedRun::class, $request->string('title')->value()),
        ]);

        return $this->done('admin.runs.index', 'Lauf angelegt.');
    }

    public function edit(HostedRun $run): Response
    {
        return Inertia::render('admin/runs/Form', ['run' => $run, 'template' => null]);
    }

    public function update(HostedRunRequest $request, HostedRun $run): RedirectResponse
    {
        $run->update($request->validated());

        return $this->done('admin.runs.index', 'Lauf gespeichert.');
    }

    public function destroy(HostedRun $run): RedirectResponse
    {
        if ($run->registrations()->exists()) {
            throw ValidationException::withMessages([
                'run' => 'Zu diesem Lauf gibt es Anmeldungen. Lösche zuerst diese.',
            ]);
        }

        $run->delete();

        return $this->done('admin.runs.index', 'Lauf gelöscht.');
    }

    public function destroyParticipantLists(HostedRun $run): RedirectResponse
    {
        $run->registrations()->whereNotNull('participant_list_path')->get()->each->deleteParticipantList();

        return $this->done('admin.runs.index', 'Alle Teilnehmerlisten gelöscht.');
    }
}

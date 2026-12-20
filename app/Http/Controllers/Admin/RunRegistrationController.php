<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Mail\RegistrationDecision;
use App\Models\HostedRun;
use App\Models\RunRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class RunRegistrationController extends Controller
{
    public function index(Request $request): Response
    {
        $runs = HostedRun::query()->orderByDesc('takes_place_at')->get(['id', 'title', 'takes_place_at', 'registration_enabled', 'registration_deadline']);
        $runId = $request->integer('lauf') ?: HostedRun::current()?->id;

        return Inertia::render('admin/registrations/Index', [
            'runs' => $runs,
            'runId' => $runId,
            'registrations' => RunRegistration::query()->where('hosted_run_id', $runId)->latest('id')->get([
                'id', 'status', 'club_name', 'chair_name', 'phone', 'email',
                'participants_count', 'runners_count', 'arrival', 'created_at',
            ]),
        ]);
    }

    public function show(RunRegistration $registration): Response
    {
        return Inertia::render('admin/registrations/Show', [
            'registration' => [
                ...$registration->load('hostedRun:id,title,takes_place_at')->toArray(),
                'arrival_label' => $registration->arrival->label(),
                'counter_invitation_label' => $registration->counter_invitation->label(),
                'has_participant_list' => $registration->participant_list_path !== null,
            ],
        ]);
    }

    public function decide(Request $request, RunRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([RegistrationStatus::Accepted->value, RegistrationStatus::Declined->value])],
            'note' => ['nullable', 'string', 'max:2000'],
        ], attributes: ['note' => 'Nachricht']);

        $decision = RegistrationStatus::from($data['status']);

        // Zuerst die Mail: Der Status soll nur dann stehen, wenn der Verein auch informiert wurde.
        try {
            Mail::to($registration->email)->send(new RegistrationDecision($registration, $decision, $data['note'] ?? null));
        } catch (Throwable $e) {
            report($e);
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Die E-Mail konnte nicht gesendet werden. Der Status wurde nicht geändert.']);

            return to_route('admin.registrations.show', $registration);
        }

        $registration->update(['status' => $decision, 'decided_at' => now()]);

        return $this->done(
            'admin.registrations.show',
            $decision === RegistrationStatus::Accepted ? 'Zusage gesendet.' : 'Absage gesendet.',
            $registration,
        );
    }

    public function participantList(RunRegistration $registration): StreamedResponse
    {
        $path = $registration->participant_list_path;
        $disk = Storage::disk(RunRegistration::DISK);
        abort_unless($path !== null && $disk->exists($path), 404);

        return $disk->download($path, $registration->participant_list_name);
    }

    public function destroyParticipantList(RunRegistration $registration): RedirectResponse
    {
        $registration->deleteParticipantList();

        return $this->done('admin.registrations.show', 'Teilnehmerliste gelöscht.', $registration);
    }

    public function signature(RunRegistration $registration): StreamedResponse
    {
        $disk = Storage::disk(RunRegistration::DISK);
        abort_unless($disk->exists($registration->signature_path), 404);

        return $disk->response($registration->signature_path, headers: ['Content-Type' => 'image/png', 'Cache-Control' => 'private, no-store']);
    }

    public function destroy(RunRegistration $registration): RedirectResponse
    {
        $runId = $registration->hosted_run_id;
        $registration->delete();

        return $this->done('admin.registrations.index', 'Anmeldung gelöscht.', ['lauf' => $runId]);
    }
}

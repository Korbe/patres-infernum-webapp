<?php

namespace App\Http\Controllers;

use App\Enums\Arrival;
use App\Enums\CounterInvitation;
use App\Http\Requests\StoreRunRegistrationRequest;
use App\Mail\RegistrationConfirmation;
use App\Mail\RegistrationReceived;
use App\Models\HostedRun;
use App\Models\RunRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class RunRegistrationController extends Controller
{
    public function current(): Response
    {
        return $this->render(HostedRun::current());
    }

    public function show(HostedRun $run): Response
    {
        return $this->render($run);
    }

    public function store(StoreRunRegistrationRequest $request, HostedRun $run): RedirectResponse
    {
        $list = $request->file('participant_list');
        $disk = Storage::disk(RunRegistration::DISK);
        $directory = 'registrations/'.$run->id;

        $listPath = $list->storeAs(
            $directory,
            Str::ulid().'.'.Str::lower($list->getClientOriginalExtension()),
            RunRegistration::DISK,
        );
        $signaturePath = $directory.'/'.Str::ulid().'-unterschrift.png';
        $signatureStored = $disk->put($signaturePath, $request->signatureImage());

        abort_if($listPath === false || ! $signatureStored, 500, 'Die Dateien konnten nicht gespeichert werden.');

        try {
            $registration = DB::transaction(fn () => $run->registrations()->create([
                ...$request->safe()->except(['participant_list', 'signature', 'terms_accepted', 'website']),
                'participant_list_path' => $listPath,
                'participant_list_name' => Str::limit($list->getClientOriginalName(), 200, ''),
                'signature_path' => $signaturePath,
                'terms_snapshot' => $run->terms,
                'terms_accepted_at' => now(),
            ]));
        } catch (Throwable $e) {
            $disk->delete([$listPath, $signaturePath]);

            throw $e;
        }

        // Die Anmeldung ist gespeichert, ein Mailproblem darf sie nicht scheitern lassen.
        $this->sendQuietly((string) config('club.notification_email'), new RegistrationReceived($registration));
        $this->sendQuietly($registration->email, new RegistrationConfirmation($registration));

        return to_route('registration.thanks', $run);
    }

    public function thanks(HostedRun $run): Response
    {
        return Inertia::render('registration/Thanks', [
            'run' => $run->only(['title', 'slug', 'takes_place_at']),
        ]);
    }

    private function render(?HostedRun $run): Response
    {
        return Inertia::render('registration/Show', [
            'run' => $run,
            'otherRuns' => HostedRun::query()->open()
                ->when($run, fn ($query) => $query->whereKeyNot($run?->id))
                ->orderBy('takes_place_at')->get(),
            'arrivals' => array_map(fn (Arrival $a) => ['value' => $a->value, 'label' => $a->label()], Arrival::cases()),
            'counterInvitations' => array_map(fn (CounterInvitation $c) => ['value' => $c->value, 'label' => $c->label()], CounterInvitation::cases()),
        ]);
    }

    private function sendQuietly(string $to, Mailable $mail): void
    {
        try {
            Mail::to($to)->send($mail);
        } catch (Throwable $e) {
            report($e);
        }
    }
}

<?php

namespace App\Mail;

use App\Enums\RegistrationStatus;
use App\Models\RunRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationDecision extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public RunRegistration $registration,
        public RegistrationStatus $decision,
        public ?string $note = null,
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->decision === RegistrationStatus::Accepted ? 'Zusage' : 'Absage';

        return new Envelope(
            replyTo: [new Address(config('club.email'), config('club.name'))],
            subject: $prefix.': '.$this->registration->hostedRun->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.registration-decision',
            with: ['accepted' => $this->decision === RegistrationStatus::Accepted],
        );
    }
}

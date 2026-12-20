<?php

namespace App\Mail;

use App\Models\RunRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RunRegistration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('club.email'), config('club.name'))],
            subject: 'Anmeldung eingelangt: '.$this->registration->hostedRun->title,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.registration-confirmation');
    }
}

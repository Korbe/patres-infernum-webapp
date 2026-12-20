<?php

namespace App\Mail;

use App\Models\RunRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RunRegistration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->registration->email, $this->registration->chair_name)],
            subject: 'Neue Laufanmeldung: '.$this->registration->club_name,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.registration-received');
    }
}

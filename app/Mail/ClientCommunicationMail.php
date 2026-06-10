<?php

namespace App\Mail;

use App\Models\Communication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientCommunicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Communication $communication) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->communication->subject,
            replyTo: [$this->communication->from_email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.client-communication',
        );
    }
}

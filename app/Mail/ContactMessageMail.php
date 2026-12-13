<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Address;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $contactMessage)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouveau message du portfolio : '.$this->contactMessage['sujet'],
            replyTo: [
                new Address($this->contactMessage['email'], $this->contactMessage['nom']),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message');
    }
}

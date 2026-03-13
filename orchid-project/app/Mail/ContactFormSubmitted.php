<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        public array $data,
        private readonly string $replyToEmail,
        private readonly string $replyToName,
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->data['subject'] ?: 'New contact form enquiry';

        return new Envelope(
            subject: 'Website enquiry: '.$subject,
            replyTo: [
                new Address($this->replyToEmail, $this->replyToName),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form-submitted',
        );
    }
}

<?php

namespace App\Mail;

use App\Models\InterviewInvite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewMagicLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public InterviewInvite $invite,
        public string $magicLink
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your interview access link'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.interview-magic-link',
            with: [
                'invite' => $this->invite,
                'magicLink' => $this->magicLink,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}


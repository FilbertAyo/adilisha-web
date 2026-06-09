<?php

namespace App\Mail;

use App\Models\PublicationAccessRequest;
use App\Models\PublicationAccessToken;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PublicationAccessApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PublicationAccessRequest $accessRequest,
        public PublicationAccessToken $token,
        public string $accessLink
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your publication access request has been approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.publication-access-approved',
        );
    }
}

<?php

namespace App\Mail;

use App\Models\PublicationAccessRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PublicationAccessRequestSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PublicationAccessRequest $accessRequest
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New publication access request: '.$this->accessRequest->request_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.publication-access-request-submitted',
        );
    }
}

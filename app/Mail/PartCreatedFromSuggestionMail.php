<?php

namespace App\Mail;

use App\Models\Part;
use App\Models\Suggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartCreatedFromSuggestionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Part $part,
        public Suggestion $suggestion
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your suggested part is now in the library – ' . $this->part->part_number,
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.part-created-from-suggestion',
        );
    }
}

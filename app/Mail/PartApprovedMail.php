<?php

namespace App\Mail;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Part $part
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your part has been approved – Z2M PartNumber',
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.part-approved',
        );
    }
}

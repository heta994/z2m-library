<?php

namespace App\Mail;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewPartApprovedVendorMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Part $part,
        public string $addDetailsUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New part added: ' . $this->part->part_number . ' – add your listing',
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-part-approved-vendor',
        );
    }
}

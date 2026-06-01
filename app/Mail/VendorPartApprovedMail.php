<?php

namespace App\Mail;

use App\Models\PartVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorPartApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PartVendor $partVendor
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your vendor listing has been approved – Z2M PartNumber',
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-part-approved',
        );
    }
}

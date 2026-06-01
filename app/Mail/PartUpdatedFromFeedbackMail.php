<?php

namespace App\Mail;

use App\Models\Part;
use App\Models\PartFeedback;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartUpdatedFromFeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Part $part,
        public PartFeedback $feedback
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Part updated from your feedback – ' . $this->part->part_number,
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.part-updated-from-feedback',
        );
    }
}

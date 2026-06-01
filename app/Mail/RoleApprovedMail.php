<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RoleApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $role
    ) {}

    public function envelope(): Envelope
    {
        $role = ucfirst($this->role);
        $action = $this->role === 'reviewer' ? 'You can now add parts' : 'You can now add vendor listings';
        return new Envelope(
            subject: 'Admin approved your request – ' . $action . ' · Z2M PartNumber',
            replyTo: [config('mail.from.address')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.role-approved',
        );
    }
}

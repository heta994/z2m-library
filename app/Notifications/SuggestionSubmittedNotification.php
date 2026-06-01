<?php

namespace App\Notifications;

use App\Models\Suggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class SuggestionSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Suggestion $suggestion,
        public ?string $url = null
    ) {
        $this->url = $url ?? route('admin.suggestions');
    }

    /** Admin: dashboard only. Reviewer: dashboard (bell) + mail. */
    public function via(object $notifiable): array
    {
        // Prevent duplicate unread suggestion notifications for the same suggestion record
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'suggestion')
            ->where('data->suggestion_id', $this->suggestion->id)
            ->exists();

        if ($exists) {
            return [];
        }

        if ($notifiable->hasRole('admin')) {
            return ['database'];
        }
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $from = $this->suggestion->from_name;
        $subject = $this->suggestion->subject ?: 'Part number suggestion';
        return (new MailMessage)
            ->subject('New suggestion: ' . Str::limit($subject, 50))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($from . ' submitted a part number suggestion.')
            ->line('Subject: ' . ($this->suggestion->subject ?: '—'))
            ->line(Str::limit($this->suggestion->message, 120))
            ->action('View suggestions', $this->url)
            ->line('Review and take action from your dashboard.');
    }

    public function toArray(object $notifiable): array
    {
        $from = $this->suggestion->from_name;
        return [
            'type' => 'suggestion',
            'suggestion_id' => $this->suggestion->id,
            'message' => $from . ' submitted a part number suggestion.',
            'subject' => $this->suggestion->subject,
            'preview' => Str::limit($this->suggestion->message, 60),
            'url' => $this->url,
        ];
    }
}

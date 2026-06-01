<?php

namespace App\Notifications;

use App\Models\PartFeedback;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class PartFeedbackNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PartFeedback $feedback,
        public ?string $url = null
    ) {
        $this->url = $url ?? route('admin.feedback');
    }

    /** Admin: dashboard only. Reviewer: dashboard (bell) + mail. */
    public function via(object $notifiable): array
    {
        // Prevent duplicate unread feedback notifications for the same feedback record
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'part_feedback')
            ->where('data->feedback_id', $this->feedback->id)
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
        $from = $this->feedback->name ?? $this->feedback->user?->name ?? 'Someone';
        $part = $this->feedback->part;
        $partLabel = $part ? ($part->part_number . ' – ' . Str::limit($part->name, 30)) : 'a part';
        return (new MailMessage)
            ->subject('New feedback on part: ' . ($part?->part_number ?? 'Part'))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($from . ' left feedback on ' . $partLabel . '.')
            ->line(Str::limit($this->feedback->message, 120))
            ->action('View feedback', $this->url)
            ->line('Review and take action from your dashboard.');
    }

    public function toArray(object $notifiable): array
    {
        $from = $this->feedback->name ?? $this->feedback->user?->name ?? 'Someone';
        $part = $this->feedback->part;
        return [
            'type' => 'part_feedback',
            'feedback_id' => $this->feedback->id,
            'message' => $from . ' left feedback on a part.',
            'feedback_preview' => Str::limit($this->feedback->message, 60),
            'part_number' => $part?->part_number,
            'part_name' => $part?->name,
            'url' => $this->url,
        ];
    }
}

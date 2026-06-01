<?php

namespace App\Notifications;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PartSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Part $part
    ) {}

    public function via(object $notifiable): array
    {
        // Prevent duplicate unread submission notifications for the same part
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'part_submitted')
            ->where('data->part_id', $this->part->id)
            ->exists();

        return $exists ? [] : ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $creatorName = $this->part->creator?->name ?? 'A reviewer';
        return [
            'type' => 'part_submitted',
            'part_id' => $this->part->id,
            'message' => $creatorName . ' submitted a new part for review.',
            'part_number' => $this->part->part_number,
            'part_name' => $this->part->name,
            'url' => $this->part->full_url,
            'review_url' => route('admin.parts.review', $this->part),
        ];
    }
}

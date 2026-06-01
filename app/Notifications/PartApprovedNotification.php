<?php

namespace App\Notifications;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PartApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public Part $part)
    {}

    public function via(object $notifiable): array
    {
        // Prevent duplicate unread approval notifications for the same part
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'part_approved')
            ->where('data->part_id', $this->part->id)
            ->exists();

        return $exists ? [] : ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'part_approved',
            'part_id' => $this->part->id,
            'message' => 'Your part was approved and is now published.',
            'part_number' => $this->part->part_number,
            'part_name' => $this->part->name,
            'url' => $this->part->full_url,
        ];
    }
}

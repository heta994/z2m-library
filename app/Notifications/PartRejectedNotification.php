<?php

namespace App\Notifications;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PartRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Part $part,
        public string $rejectionReason
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'part_rejected',
            'message' => 'Your part was rejected.',
            'part_number' => $this->part->part_number,
            'part_name' => $this->part->name,
            'rejection_reason' => $this->rejectionReason,
            'url' => route('reviewer.dashboard'),
        ];
    }
}

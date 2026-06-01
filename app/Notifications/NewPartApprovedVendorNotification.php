<?php

namespace App\Notifications;

use App\Models\Part;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewPartApprovedVendorNotification extends Notification
{
    use Queueable;

    public function __construct(public Part $part)
    {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_part_approved',
            'message' => 'A new part was added to the library. Add your listing if you stock it.',
            'part_number' => $this->part->part_number,
            'part_name' => $this->part->name,
            'url' => route('vendor-parts.create', ['part_id' => $this->part->id]),
        ];
    }
}

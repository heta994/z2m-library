<?php

namespace App\Notifications;

use App\Models\PartVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VendorPartSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PartVendor $partVendor
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $submitterName = $this->partVendor->submittedBy?->name ?? 'A vendor';
        $part = $this->partVendor->part;
        return [
            'type' => 'vendor_part_submitted',
            'message' => $submitterName . ' submitted a new vendor listing for review.',
            'part_name' => $part?->name,
            'part_number' => $part?->part_number,
            'url' => route('admin.pending'),
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\PartVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VendorPartApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public PartVendor $partVendor)
    {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $part = $this->partVendor->part;
        return [
            'type' => 'vendor_part_approved',
            'message' => 'Your listing was approved and is now visible on the part page.',
            'part_number' => $part?->part_number,
            'part_name' => $part?->name,
            'url' => $part ? $part->full_url : route('vendor.dashboard'),
        ];
    }
}

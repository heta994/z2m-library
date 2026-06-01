<?php

namespace App\Notifications;

use App\Models\PartVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VendorPartRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PartVendor $partVendor,
        public string $rejectionReason
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $part = $this->partVendor->part;
        return [
            'type' => 'vendor_part_rejected',
            'message' => 'Your listing was rejected.',
            'part_number' => $part?->part_number,
            'part_name' => $part?->name,
            'rejection_reason' => $this->rejectionReason,
            'url' => route('vendor.dashboard'),
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\RoleRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RoleApplicationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public RoleRequest $roleRequest
    ) {}

    public function via(object $notifiable): array
    {
        // Prevent duplicate unread application notifications for the same role request
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'role_application')
            ->where('data->role_request_id', $this->roleRequest->id)
            ->exists();

        return $exists ? [] : ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $user = $this->roleRequest->user;
        $role = ucfirst($this->roleRequest->role);
        return [
            'type' => 'role_application',
            'role_request_id' => $this->roleRequest->id,
            'message' => $user->name . ' applied to become a ' . $role . '.',
            'user_name' => $user->name,
            'user_email' => $user->email,
            'role' => $this->roleRequest->role,
            'url' => route('admin.role-requests'),
        ];
    }
}

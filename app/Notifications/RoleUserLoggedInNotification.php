<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RoleUserLoggedInNotification extends Notification
{
    use Queueable;

    public function __construct(
        public User $user,
        public string $role
    ) {}

    public function via(object $notifiable): array
    {
        // Prevent duplicate unread login notifications for the same user within 24h
        $exists = $notifiable->unreadNotifications()
            ->where('data->type', 'role_user_login')
            ->where('data->user_email', $this->user->email)
            ->where('created_at', '>', now()->subHours(24))
            ->exists();

        return $exists ? [] : ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $roleLabel = ucfirst($this->role);
        return [
            'type' => 'role_user_login',
            'message' => $this->user->name . ' (' . $roleLabel . ') logged in.',
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'role' => $this->role,
            'url' => route('admin.dashboard'),
        ];
    }
}

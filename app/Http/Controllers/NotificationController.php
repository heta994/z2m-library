<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /** Admin only: notification types to show (vendor register, vendor listing, part submitted, suggest/feedback). */
    private const ADMIN_VISIBLE_TYPES = [
        'role_application',      // vendor first time register
        'vendor_part_submitted', // vendor add listing
        'part_submitted',        // reviewer add/edit part
        'suggestion',           // contributor suggest
        'part_feedback',         // contributor feedback
    ];

    /**
     * Notifications query for current user.
     * Admin: only role_application, vendor_part_submitted, part_submitted, suggestion, part_feedback.
     * Reviewer/Vendor: exclude role_user_login (no "X logged in" notifications).
     */
    private function notificationsQuery()
    {
        $query = Auth::user()->notifications()->latest();
        if (Auth::user()->hasRole('admin')) {
            $placeholders = implode(',', array_fill(0, count(self::ADMIN_VISIBLE_TYPES), '?'));
            $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')) IN ({$placeholders})", self::ADMIN_VISIBLE_TYPES);
        } else {
            $query->whereRaw("COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')), '') != ?", ['role_user_login']);
        }
        return $query;
    }

    /**
     * Unread notifications query (same filter as above).
     */
    private function unreadQuery()
    {
        $query = Auth::user()->unreadNotifications();
        if (Auth::user()->hasRole('admin')) {
            $placeholders = implode(',', array_fill(0, count(self::ADMIN_VISIBLE_TYPES), '?'));
            $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')) IN ({$placeholders})", self::ADMIN_VISIBLE_TYPES);
        } else {
            $query->whereRaw("COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')), '') != ?", ['role_user_login']);
        }
        return $query;
    }

    public function index(Request $request)
    {
        $notifications = $this->notificationsQuery()->paginate(20)->withQueryString();
        $unreadCount = $this->unreadQuery()->count();

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
        ]);
    }

    public function markAllRead(Request $request)
    {
        $this->unreadQuery()->get()->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Mark a single notification as read and redirect to its action URL.
     */
    public function readAndRedirect(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $data = $notification->data ?? [];
        $url = $data['review_url'] ?? $data['url'] ?? route('dashboard');
        $notification->markAsRead();

        return redirect()->to($url);
    }
    /**
     * Get notification updates (count and HTML) for polling.
     */
    public function getUpdates(Request $request)
    {
        $unreadCount = $this->unreadQuery()->count();
        $notifications = $this->unreadQuery()->get();
        
        $html = view('components.notification-dropdown-items', ['notifications' => $notifications])->render();
        
        return response()->json([
            'count' => $unreadCount,
            'html' => $html,
        ]);
    }
}

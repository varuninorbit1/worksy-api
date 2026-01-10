<?php

namespace App\Http\Controllers\ActionControllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationActionControllerAuthi
{
    /**
     * Return unread notification count for logged-in user
     * Called as: notificationAction.unreadCount
     */
    public function unreadCount()
    {
        $userId = Auth::id();

        $count = Notification::where('user_id', $userId)
            ->where('status', 'unread')
            ->count();

        return [
            'count' => $count
        ];
    }

    /**
     * List notifications for logged-in user
     * Called as: notificationAction.list
     */
    public function list()
    {
        $userId = Auth::id();

        return Notification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get([
                'notif_id',
                'message',
                'status',
                'created_at',
                'context_type',
                'context_id'
            ]);
    }

    /**
     * Mark a notification as read
     * Called as: notificationAction.markRead
     */
    public function markRead()
    {
        $userId = Auth::id();
        $notifId = request()->input('notif_id');

        Notification::where('notif_id', $notifId)
            ->where('user_id', $userId)
            ->update([
                'status' => 'read'
            ]);

        return ['success' => true];
    }
}

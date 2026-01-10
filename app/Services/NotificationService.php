<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Create a notification (basic).
     * Use this only when duplicates are acceptable.
     */
    public static function notify(
        int $userId,
        string $message,
        ?string $contextType = null,
        ?int $contextId = null
    ): void {
        Notification::create([
            'user_id'      => $userId,
            'message'      => $message,
            'status'       => 'unread',
            'context_type' => $contextType,
            'context_id'   => $contextId,
        ]);
    }

    /**
     * Create a notification only once per event (IDEMPOTENT).
     * This is the RECOMMENDED method for job lifecycle events.
     *
     * Example eventKey:
     *   job.accepted.12
     *   job.started.12
     *   job.ended.12
     */
    public static function notifyOnce(
        int $userId,
        string $eventKey,
        string $message,
        ?string $contextType = null,
        ?int $contextId = null
    ): void {
        Notification::firstOrCreate(
            [
                'user_id'   => $userId,
                'event_key' => $eventKey,
            ],
            [
                'message'      => $message,
                'status'       => 'unread',
                'context_type' => $contextType,
                'context_id'   => $contextId,
            ]
        );
    }

    /**
     * Mark a single notification as read
     */
    public static function markRead(int $notifId, int $userId): void
    {
        Notification::where('notif_id', $notifId)
            ->where('user_id', $userId)
            ->update(['status' => 'read']);
    }

    /**
     * Mark all notifications as read for a user
     */
    public static function markAllRead(int $userId): void
    {
        Notification::where('user_id', $userId)
            ->where('status', 'unread')
            ->update(['status' => 'read']);
    }
}

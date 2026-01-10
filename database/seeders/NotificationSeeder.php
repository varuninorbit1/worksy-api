<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $notifications = [

            /* -----------------------------
             | Customer (user_id = 1)
             |------------------------------
             */
            [
                'user_id'    => 1,
                'message'    => 'Your job has been accepted by the worker.',
                'status'     => 'unread',
                'created_at' => $now->copy()->subMinutes(15),
                'updated_at' => $now->copy()->subMinutes(15),
            ],
            [
                'user_id'    => 1,
                'message'    => 'Payment is pending for your accepted job.',
                'status'     => 'unread',
                'created_at' => $now->copy()->subMinutes(7),
                'updated_at' => $now->copy()->subMinutes(7),
            ],
            [
                'user_id'    => 1,
                'message'    => 'Your job has been completed. Please provide feedback.',
                'status'     => 'read',
                'created_at' => $now->copy()->subDays(1),
                'updated_at' => $now->copy()->subDays(1),
            ],

            /* -----------------------------
             | Worker (user_id = 3)
             |------------------------------
             */
            [
                'user_id'    => 3,
                'message'    => 'You have a new job request.',
                'status'     => 'unread',
                'created_at' => $now->copy()->subMinutes(20),
                'updated_at' => $now->copy()->subMinutes(20),
            ],
            [
                'user_id'    => 3,
                'message'    => 'Payment has been confirmed. You may start the job.',
                'status'     => 'unread',
                'created_at' => $now->copy()->subMinutes(3),
                'updated_at' => $now->copy()->subMinutes(3),
            ],
            [
                'user_id'    => 3,
                'message'    => 'Please mark the job as started once work begins.',
                'status'     => 'read',
                'created_at' => $now->copy()->subHours(5),
                'updated_at' => $now->copy()->subHours(5),
            ],
        ];

        Notification::insert($notifications);

        Notification::create([
            'user_id'      => 1,
            'message'      => 'Your job has been accepted',
            'status'       => 'unread',
            'context_type' => 'job',
            'context_id'   => 12,
        ]);
    }
}

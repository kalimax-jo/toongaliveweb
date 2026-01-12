<?php

namespace App\Services;

use App\Models\User;
use App\Models\PushNotification;
use App\Jobs\PushNotificationJob;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class NotificationService
{
    /**
    * Create a notification record and dispatch push.
    */
    public function sendToUser(int $userId, string $title, string $body, array $options = []): PushNotification
    {
        $payload = [
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => Arr::get($options, 'type'),
            'category' => Arr::get($options, 'category'),
            'data' => Arr::get($options, 'data', []),
            'channel' => 'push',
            'status' => 'queued',
        ];

        if (Schema::hasColumn('notifications', 'id')) {
            $payload['id'] = (string) Str::uuid();
        }

        if (Schema::hasColumn('notifications', 'notifiable_id')) {
            $payload['notifiable_id'] = $userId;
        }
        if (Schema::hasColumn('notifications', 'notifiable_type')) {
            $payload['notifiable_type'] = User::class;
        }

        $notification = PushNotification::create($payload);

        PushNotificationJob::dispatch($notification);

        return $notification;
    }

    /**
    * Send a notification to all users in the given roles.
    *
    * @return array<int, PushNotification>
    */
    public function sendToRoles(array $roles, string $title, string $body, array $options = []): array
    {
        $roleList = array_values(array_filter(array_map('strval', $roles)));
        if (empty($roleList)) {
            return [];
        }

        $userIds = User::query()
            ->whereIn('role', $roleList)
            ->where('is_active', true)
            ->pluck('id');

        $sent = [];
        foreach ($userIds as $id) {
            $sent[] = $this->sendToUser((int) $id, $title, $body, $options);
        }

        return $sent;
    }
}

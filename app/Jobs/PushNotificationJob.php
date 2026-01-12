<?php

namespace App\Jobs;

use App\Models\PushNotification;
use App\Models\NotificationDevice;
use App\Services\Firebase\FcmV1;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class PushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public ?int $timeout = 15;

    public function __construct(public PushNotification $notification)
    {
    }

    public function handle(): void
    {
        $notif = $this->notification->fresh();
        if (!$notif) {
            return;
        }

        $tokens = NotificationDevice::where('user_id', $notif->user_id)
            ->pluck('token')
            ->filter()
            ->values()
            ->all();

        if (empty($tokens)) {
            $notif->update(['status' => 'sent', 'sent_at' => now()]);
            return;
        }

        try {
            $client = new FcmV1();
            $client->sendToTokens(
                $tokens,
                $notif->title,
                $notif->body,
                array_filter([
                    'notification_id' => $notif->id,
                    'type' => $notif->type,
                    'category' => $notif->category,
                    'payload' => $notif->data,
                ], fn($v) => $v !== null)
            );
        } catch (Throwable $e) {
            Log::warning('PushNotificationJob: FCM v1 send failed', [
                'notification_id' => $notif->id,
                'error' => $e->getMessage(),
            ]);
            $notif->update(['status' => 'failed']);
            return;
        }

        $notif->update(['status' => 'sent', 'sent_at' => now()]);
    }
}

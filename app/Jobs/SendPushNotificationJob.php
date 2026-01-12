<?php

namespace App\Jobs;

use App\Models\NotificationDevice;
use App\Models\PushNotification;
use App\Services\Firebase\FcmV1;
use App\Services\Push\ApnsService;
use App\Services\Push\PushResult;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public ?int $timeout = 60;
    protected ?PushNotification $notificationRecord = null;

    public function __construct(
        public string $title,
        public string $body,
        public ?string $platform = null,
        public ?string $minVersion = null,
        public ?array $userIds = null,
        public array $data = [],
        public ?string $role = null,
        public ?string $imageUrl = null
    ) {
    }

    public function handle(FcmV1 $fcm, ApnsService $apns): void
    {
        $query = NotificationDevice::query();

        if ($this->platform) {
            $query->where('platform', $this->platform);
        }

        if ($this->role) {
            $query->whereHas('user', fn($q) => $q->where('role', $this->role));
        }

        if (!empty($this->userIds)) {
            $query->whereIn('user_id', $this->userIds);
        }

        $this->notificationRecord();
        $devices = $query->get();
        foreach ($devices as $device) {
            if (!$this->shouldSendToDevice($device)) {
                continue;
            }

            $result = $this->dispatchToDevice($device, $fcm, $apns);

            $device->forceFill(['last_seen_at' => now()])->saveQuietly();

            if ($result->shouldDeleteToken) {
                $device->delete();
            }
        }

        $this->finalizeNotifications();
    }

    protected function shouldSendToDevice(NotificationDevice $device): bool
    {
        if (!$this->minVersion) {
            return true;
        }

        $current = $device->app_version ?: '0.0.0';
        return version_compare($current, $this->minVersion, '<');
    }

    protected function dispatchToDevice(NotificationDevice $device, FcmV1 $fcm, ApnsService $apns): PushResult
    {
        $payload = $this->buildPayload($device);

        if ($device->platform === 'ios') {
            return $apns->sendToToken($device->token, $this->title, $this->body, $payload);
        }

        return $fcm->sendToToken($device->token, $this->title, $this->body, $payload);
    }

    protected function buildPayload(NotificationDevice $device): array
    {
        return array_filter([
            ...$this->data,
            'platform' => $device->platform,
            'user_id' => $device->user_id,
            'image_url' => $this->imageUrl,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function notificationRecord(): PushNotification
    {
        return $this->notificationRecord ??= tap(PushNotification::create([
            'user_id' => null,
            'title' => $this->title,
            'body' => $this->body,
            'type' => $this->notificationType(),
            'category' => $this->notificationCategory(),
            'data' => $this->notificationPayload(),
            'channel' => 'push',
            'audience' => $this->notificationAudience(),
            'platform' => $this->platform,
            'min_version' => $this->minVersion,
            'target_role' => $this->role,
            'target_user_ids' => $this->userIds ?: null,
            'image_url' => $this->imageUrl,
            'status' => 'queued',
        ]), function (PushNotification $record) {
            Log::info('PushNotificationJob created broadcast record', [
                'id' => $record->id,
                'title' => $record->title,
            ]);
        });
    }

    protected function notificationPayload(): array
    {
        return array_filter([
            ...$this->data,
            'image_url' => $this->imageUrl,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function notificationType(): string
    {
        return strtolower((string) ($this->data['type'] ?? 'system'));
    }

    protected function notificationCategory(): ?string
    {
        return $this->data['category'] ?? null;
    }

    protected function notificationAudience(): string
    {
        return $this->data['audience'] ?? 'global';
    }

    protected function finalizeNotifications(): void
    {
        if ($this->notificationRecord) {
            $this->notificationRecord->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            Log::info('PushNotificationJob updated broadcast record', [
                'id' => $this->notificationRecord->id,
                'status' => $this->notificationRecord->status,
            ]);
        }
    }
}

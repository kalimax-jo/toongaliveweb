<?php

namespace App\Services\Push;

use Illuminate\Support\Facades\Log;
use RuntimeException;

class ApnsService
{
    private string $keyId;
    private string $teamId;
    private string $bundleId;
    private string $keyPath;

    public function __construct()
    {
        $config = config('services.apns', []);

        $this->keyId = (string) ($config['key_id'] ?? '');
        $this->teamId = (string) ($config['team_id'] ?? '');
        $this->bundleId = (string) ($config['bundle_id'] ?? '');
        $this->keyPath = (string) ($config['key_path'] ?? '');

        if (!$this->keyId || !$this->teamId || !$this->bundleId) {
            throw new RuntimeException('APNs configuration is missing.');
        }

        if (!file_exists($this->keyPath)) {
            throw new RuntimeException("APNs key file not found at {$this->keyPath}");
        }
    }

    public function sendToToken(string $token, string $title, string $body, array $data = []): PushResult
    {
        $jwt = $this->generateJwt();
        $url = "https://api.push.apple.com/3/device/{$token}";

        $payload = [
            'aps' => [
                'alert' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'sound' => 'default',
            ],
        ];

        if (!empty($data)) {
            $payload = array_merge($payload, $data);
        }

        $payloadJson = json_encode($payload);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2_0,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payloadJson,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "authorization: bearer {$jwt}",
                "apns-topic: {$this->bundleId}",
                'apns-push-type: alert',
                'apns-priority: 10',
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            Log::warning('APNs curl error', ['token' => $token, 'error' => $curlError]);
            return PushResult::failure(false, null, $curlError);
        }

        $shouldDelete = $status === 410;
        $body = $response ?? '';

        if ($status >= 400) {
            $reason = $this->extractApnsReason($body);
            if ($reason === 'Unregistered') {
                $shouldDelete = true;
            }
            Log::warning('APNs send failed', [
                'token' => $token,
                'status' => $status,
                'body' => $body,
            ]);
            return PushResult::failure($shouldDelete, $status, $body);
        }

        return PushResult::success();
    }

    private function generateJwt(): string
    {
        $header = $this->base64Url(json_encode(['alg' => 'ES256', 'kid' => $this->keyId]));
        $claims = $this->base64Url(json_encode([
            'iss' => $this->teamId,
            'iat' => time(),
        ]));

        $token = "{$header}.{$claims}";

        $privateKey = openssl_pkey_get_private(file_get_contents($this->keyPath));
        if (!$privateKey) {
            throw new RuntimeException('Unable to read APNs private key.');
        }

        $signature = '';
        openssl_sign($token, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        openssl_pkey_free($privateKey);

        return "{$token}.{$this->base64Url($signature)}";
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function extractApnsReason(string $body): ?string
    {
        if (!$body) {
            return null;
        }

        try {
            $json = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
            return $json['reason'] ?? null;
        } catch (\Throwable) {
            return null;
        }
    }
}

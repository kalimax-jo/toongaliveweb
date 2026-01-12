<?php

namespace App\Services\Firebase;

use App\Services\Push\PushResult;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class FcmV1
{
    private const TOKEN_URI = 'https://oauth2.googleapis.com/token';
    private const SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';

    private string $projectId;
    private string $clientEmail;
    private string $privateKey;
    private ?string $credentialsPath;

    public function __construct()
    {
        $this->projectId = config('services.firebase.project_id');
        $this->clientEmail = config('services.firebase.client_email');
        $this->privateKey = (string) config('services.firebase.private_key');
        $this->credentialsPath = config('services.firebase.credentials_path');

        if (
            (!$this->projectId || !$this->clientEmail || !$this->privateKey) &&
            $this->credentialsPath &&
            file_exists($this->credentialsPath)
        ) {
            $contents = json_decode(file_get_contents($this->credentialsPath), true);
            if (is_array($contents)) {
                $this->projectId = $this->projectId ?: ($contents['project_id'] ?? $this->projectId);
                $this->clientEmail = $this->clientEmail ?: ($contents['client_email'] ?? $this->clientEmail);
                $this->privateKey = $this->privateKey ?: ($contents['private_key'] ?? $this->privateKey);
            }
        }

        if (!$this->projectId || !$this->clientEmail || !$this->privateKey) {
            $cfgPath = $this->credentialsPath ? " (credentials file: {$this->credentialsPath})" : '';
            throw new RuntimeException(
                "Firebase config is missing. Please set FIREBASE_PROJECT_ID, FIREBASE_CLIENT_EMAIL and FIREBASE_PRIVATE_KEY{$cfgPath}."
            );
        }
    }

    /**
     * Send a notification to multiple device tokens using FCM HTTP v1.
     *
     * @param  array<int, string>  $tokens
     */
    public function sendToTokens(array $tokens, string $title, string $body, array $data = []): void
    {
        foreach ($tokens as $token) {
            $this->sendToToken($token, $title, $body, $data);
        }
    }

    public function sendToToken(string $token, string $title, string $body, array $data = []): PushResult
    {
        $imageUrl = $data['image_url'] ?? null;
        unset($data['image_url']);

        $data = $this->stringifyData($data);
        $accessToken = $this->getAccessToken();
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $notification = array_filter([
            'title' => $title,
            'body' => $body,
            'image' => $imageUrl,
        ]);

        $payload = [
            'message' => array_filter([
                'token' => $token,
                'notification' => $notification,
                'data' => $data,
            ]),
        ];

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->post($url, $payload);

        if ($response->failed()) {
            $body = $response->body();
            Log::warning('FCM v1 send failed', [
                'token' => $token,
                'status' => $response->status(),
                'body' => $body,
            ]);

            return PushResult::failure(
                $this->shouldDeleteToken($response->status(), $body),
                $response->status(),
                $body
            );
        }

        return PushResult::success();
    }

    private function shouldDeleteToken(int $status, string $body): bool
    {
        if ($status === 404 || $status === 410) {
            return true;
        }

        return str_contains($body, 'NotRegistered')
            || str_contains($body, 'InvalidRegistration')
            || str_contains($body, 'MissingRegistration');
    }

    private function getAccessToken(): string
    {
        return Cache::remember('firebase_fcm_access_token', 50 * 60, function () {
            $now = time();

            $header = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = $this->base64Url(json_encode([
                'iss' => $this->clientEmail,
                'scope' => self::SCOPE,
                'aud' => self::TOKEN_URI,
                'iat' => $now,
                'exp' => $now + 3600,
            ]));

            $jwt = "{$header}.{$claims}";
            $privateKey = $this->normalizePrivateKey($this->privateKey);

            $signature = '';
            openssl_sign($jwt, $signature, $privateKey, 'sha256WithRSAEncryption');
            $signedJwt = "{$jwt}." . $this->base64Url($signature);

            $response = Http::asForm()->post(self::TOKEN_URI, [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $signedJwt,
            ]);

            if ($response->failed()) {
                throw new RuntimeException('Unable to obtain FCM access token: ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function normalizePrivateKey(string $key): string
    {
        // Env files often store the key with literal \n sequences.
        return str_replace(["\\n", "\r\n"], ["\n", "\n"], $key);
    }

    /**
     * FCM requires string values in the data payload.
     *
     * @param  array<string,mixed>  $data
     * @return array<string,string>
     */
    private function stringifyData(array $data): array
    {
        $stringified = [];
        foreach ($data as $k => $v) {
            if ($v === null) {
                continue;
            }
            if (is_scalar($v)) {
                $stringified[$k] = (string) $v;
            } else {
                $stringified[$k] = json_encode($v);
            }
        }

        return $stringified;
    }
}

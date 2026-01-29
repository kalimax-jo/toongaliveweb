<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use App\Services\Momo\MomoHttpClient;

/**
 * Retrieve and cache MTN MoMo OAuth tokens for collection and disbursement APIs.
 */
class MomoTokenService
{
    public const COLLECTION = 'collection';
    public const DISBURSEMENT = 'disbursement';

    /**
     * Retrieve a bearer token for the requested channel.
     */
    public function getToken(string $channel = self::COLLECTION): string
    {
        $channel = $this->normalizeChannel($channel);
        $cacheKey = $this->cacheKey($channel);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $token = $this->requestToken($channel);
        Cache::put($cacheKey, $token['access_token'], ($token['expires_in'] ?? 3600) - 60);

        return $token['access_token'];
    }

    /**
     * Prime both tokens (used by scheduled warm-up).
     */
    public function warmTokens(): void
    {
        $this->getToken(self::COLLECTION);
        $this->getToken(self::DISBURSEMENT);
    }

    protected function requestToken(string $channel): array
    {
        $config = $this->channelConfig($channel);

        $tokenPath = $channel === self::DISBURSEMENT ? '/disbursement/token/' : '/collection/token/';

        $response = MomoHttpClient::request()->withHeaders([
            'Authorization' => 'Basic ' . $config['auth'],
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
            'Content-Type' => 'application/json',
        ])
            // MTN proxy requires Content-Length, so send an explicit empty JSON body.
            ->withBody('{}', 'application/json')
            ->post($config['base_url'] . $tokenPath);

        if ($response->failed()) {
            throw new Exception("Failed to fetch {$channel} token: {$response->body()}");
        }

        return $response->json();
    }

    protected function channelConfig(string $channel): array
    {
        if ($channel === self::DISBURSEMENT) {
            $config = config('services.momo.disbursement', []);
            $baseUrl = rtrim((string) ($config['base_url'] ?? config('services.momo.base_url')) , '/');
        } else {
            $config = config('services.momo', []);
            $baseUrl = rtrim((string) ($config['base_url'] ?? ''), '/');
        }

        $primaryKey = $config['primary_key'] ?? null;
        $auth = $config['auth'] ?? null;

        if (!$baseUrl || !$primaryKey || !$auth) {
            throw new Exception("Missing MoMo configuration for channel [{$channel}]");
        }

        return [
            'primary_key' => $primaryKey,
            'auth' => $auth,
            'base_url' => $baseUrl,
        ];
    }

    protected function cacheKey(string $channel): string
    {
        $env = config('services.momo.environment', 'sandbox');

        return "momo_token_{$env}_{$channel}";
    }

    protected function normalizeChannel(string $channel): string
    {
        return $channel === self::DISBURSEMENT ? self::DISBURSEMENT : self::COLLECTION;
    }
}

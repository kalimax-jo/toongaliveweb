<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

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

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $config['auth'],
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
            'Content-Type' => 'application/json',
        ])->post($config['base_url'] . '/token/');

        if ($response->failed()) {
            throw new Exception("Failed to fetch {$channel} token: {$response->body()}");
        }

        return $response->json();
    }

    protected function channelConfig(string $channel): array
    {
        $config = config("services.momo.{$channel}");

        if (!$config || empty($config['base_url']) || empty($config['primary_key']) || empty($config['auth'])) {
            throw new Exception("Missing MoMo configuration for channel [{$channel}]");
        }

        return $config;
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

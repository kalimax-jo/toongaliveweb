<?php

namespace App\Services\Momo;

use App\Services\MomoTokenService;
use Exception;
use Illuminate\Http\Client\Response;
use App\Services\Momo\MomoHttpClient;
use Illuminate\Support\Str;

class CollectionClient
{
    public function __construct(private readonly MomoTokenService $tokenService)
    {
    }

    /**
     * Initiate a Request-to-Pay transaction.
     *
     * @return array{reference_id:string,response:Response}
     */
    public function requestToPay(array $payload, ?string $referenceId = null): array
    {
        $config = $this->config();
        $reference = $referenceId ?? (string) Str::uuid();
        $token = $this->tokenService->getToken(MomoTokenService::COLLECTION);

        $headers = [
            'Authorization' => "Bearer {$token}",
            'X-Reference-Id' => $reference,
            'X-Target-Environment' => config('services.momo.environment', 'sandbox'),
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
            'Content-Type' => 'application/json',
        ];

        if ($callback = config('services.momo.callback_url')) {
            $headers['X-Callback-Url'] = $callback;
        }

        $response = MomoHttpClient::request()
            ->withHeaders($headers)
            ->post($config['base_url'] . '/collection/v1_0/requesttopay', $payload);

        if ($response->failed()) {
            throw new Exception("MoMo request to pay failed: {$response->body()}");
        }

        return [
            'reference_id' => $reference,
            'response' => $response,
        ];
    }

    /**
     * Fetch the status of a Request-to-Pay transaction.
     */
    public function getRequestStatus(string $referenceId): Response
    {
        $config = $this->config();
        $token = $this->tokenService->getToken(MomoTokenService::COLLECTION);

        return MomoHttpClient::request()->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Target-Environment' => config('services.momo.environment', 'sandbox'),
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
        ])->get($config['base_url'] . '/collection/v1_0/requesttopay/' . $referenceId);
    }

    protected function config(): array
    {
        $config = [
            'primary_key' => config('services.momo.primary_key'),
            'user_id' => config('services.momo.user_id'),
            'api_key' => config('services.momo.api_key'),
            'auth' => config('services.momo.auth'),
            'base_url' => rtrim((string) config('services.momo.base_url'), '/'),
        ];

        if (!$config || empty($config['base_url'])) {
            throw new Exception('MoMo collection configuration is incomplete.');
        }

        return $config;
    }
}

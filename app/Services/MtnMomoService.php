<?php

namespace App\Services;

use Exception;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Support\Msisdn;

class MtnMomoService
{
    protected string $baseUrl;
    protected string $subscriptionKey;
    protected string $authString;
    protected string $environment;
    protected string $currency;

    public function __construct()
    {
        $config = config('services.momo', []);

        $this->baseUrl = rtrim((string) ($config['base_url'] ?? ''), '/');
        $this->subscriptionKey = (string) ($config['primary_key'] ?? '');
        $this->authString = (string) ($config['auth'] ?? '');
        $this->environment = (string) ($config['environment'] ?? 'sandbox');
        $this->currency = (string) ($config['currency'] ?? 'RWF');
    }

    /**
    * Retrieve OAuth access token for Collections.
    */
    public function getToken(): array
    {
        $url = "{$this->baseUrl}/collection/token/";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $this->authString,
                'Ocp-Apim-Subscription-Key' => $this->subscriptionKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->connectTimeout(10)->post($url, []);

            if ($response->failed()) {
                Log::error('momo.collection.token_failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'message' => 'Failed to fetch collection token',
                    'body' => $this->safeBody($response),
                ];
            }

            $json = $response->json();

            return [
                'success' => true,
                'token' => $json['access_token'] ?? null,
                'expires_in' => $json['expires_in'] ?? null,
                'status' => $response->status(),
            ];
        } catch (Exception $e) {
            Log::error('momo.collection.token_exception', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'message' => 'Token request exception',
            ];
        }
    }

    /**
    * Initiate Request To Pay.
    */
    public function requestToPay(string $msisdn, float $amount, ?string $currency = null): array
    {
        $currency = $currency ?: $this->currency;
        $referenceId = (string) Str::uuid();
        $tokenResp = $this->getToken();

        if (!$tokenResp['success'] || empty($tokenResp['token'])) {
            return [
                'success' => false,
                'status' => $tokenResp['status'] ?? 500,
                'message' => $tokenResp['message'] ?? 'Unable to fetch token',
                'reference_id' => $referenceId,
            ];
        }

        $normalizedMsisdn = Msisdn::normalizeRwanda($msisdn) ?? $msisdn;
        $payload = [
            'amount' => $this->formatAmountForCurrency($amount, $currency),
            'currency' => $currency,
            'externalId' => 'ORDER-' . time(),
            'payer' => [
                'partyIdType' => 'MSISDN',
                'partyId' => $normalizedMsisdn,
            ],
            'payerMessage' => 'Toonga payment',
            'payeeNote' => 'Toonga checkout',
        ];

        $url = "{$this->baseUrl}/collection/v1_0/requesttopay";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $tokenResp['token'],
                'X-Reference-Id' => $referenceId,
                'X-Target-Environment' => $this->environment,
                'Ocp-Apim-Subscription-Key' => $this->subscriptionKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->connectTimeout(10)->post($url, $payload);

            if ($response->status() !== 202) {
                Log::error('momo.collection.requesttopay_failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'reference_id' => $referenceId,
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'message' => 'Failed to initiate MoMo payment',
                    'body' => $this->safeBody($response),
                    'reference_id' => $referenceId,
                ];
            }

            return [
                'success' => true,
                'status' => $response->status(),
                'reference_id' => $referenceId,
                'body' => $this->safeBody($response),
            ];
        } catch (Exception $e) {
            Log::error('momo.collection.requesttopay_exception', [
                'message' => $e->getMessage(),
                'reference_id' => $referenceId,
            ]);

            return [
                'success' => false,
                'status' => 500,
                'message' => 'Request To Pay exception',
                'reference_id' => $referenceId,
            ];
        }
    }

    /**
    * Check Request To Pay status.
    */
    public function checkStatus(string $referenceId): array
    {
        $tokenResp = $this->getToken();

        if (!$tokenResp['success'] || empty($tokenResp['token'])) {
            return [
                'success' => false,
                'status' => $tokenResp['status'] ?? 500,
                'message' => $tokenResp['message'] ?? 'Unable to fetch token',
            ];
        }

        $url = "{$this->baseUrl}/collection/v1_0/requesttopay/{$referenceId}";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $tokenResp['token'],
                'X-Target-Environment' => $this->environment,
                'Ocp-Apim-Subscription-Key' => $this->subscriptionKey,
            ])->get($url);

            if ($response->failed()) {
                Log::error('momo.collection.status_failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'reference_id' => $referenceId,
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'message' => 'Failed to fetch payment status',
                    'body' => $this->safeBody($response),
                    'reference_id' => $referenceId,
                ];
            }

            return [
                'success' => true,
                'status' => $response->status(),
                'reference_id' => $referenceId,
                'body' => $this->safeBody($response),
            ];
        } catch (Exception $e) {
            Log::error('momo.collection.status_exception', [
                'message' => $e->getMessage(),
                'reference_id' => $referenceId,
            ]);

            return [
                'success' => false,
                'status' => 500,
                'message' => 'Status check exception',
                'reference_id' => $referenceId,
            ];
        }
    }

    protected function safeBody(Response $response): array|string|null
    {
        try {
            return $response->json();
        } catch (Exception) {
            $body = $response->body();
            return $body === '' ? null : $body;
        }
    }

    private function formatAmountForCurrency(float $amount, string $currency): string
    {
        if (strtoupper($currency) === 'RWF') {
            return number_format($amount, 0, '.', '');
        }

        return number_format($amount, 2, '.', '');
    }
}

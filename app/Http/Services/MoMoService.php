<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Class MoMoService
 *
 * Small wrapper service for interacting with a Mobile Money provider API.
 * This is intentionally generic — configure endpoints and API key via
 * `config('services.momo.*')` or environment variables.
 *
 * Example .env keys:
 *  MOMO_ENDPOINT=https://api.momo.example/v1
 *  MOMO_API_KEY=sk_...
 *  MOMO_TIMEOUT=10
 */
class MoMoService
{
    protected string $endpoint;
    protected ?string $apiKey;
    protected int $timeout;

    public function __construct()
    {
        $this->endpoint = config('services.momo.endpoint') ?? env('MOMO_ENDPOINT', '');
        $this->apiKey = config('services.momo.key') ?? env('MOMO_API_KEY', null);
        $this->timeout = (int)(config('services.momo.timeout') ?? env('MOMO_TIMEOUT', 10));
    }

    /**
     * Initiate a payment/transfer to a mobile money number.
     *
     * @param string $phone  Mobile number in local or international format
     * @param int|float $amount Amount in major currency units (e.g. 1000 for 1000 RWF)
     * @param string|null $currency Currency code (default RWF)
     * @param string|null $reference Client reference id
     * @param string $provider Optional provider identifier (mtn/airtel)
     * @return array ['success'=>bool, 'statusCode'=>int, 'data'=>mixed, 'error'=>string|null]
     */
    public function initiateTransfer(string $phone, $amount, ?string $currency = 'RWF', ?string $reference = null, string $provider = 'mtn'): array
    {
        $phone = $this->sanitizePhone($phone);

        $payload = [
            'to' => $phone,
            'amount' => (float)$amount,
            'currency' => $currency,
            'provider' => $provider,
            'reference' => $reference ?? 'ref_'.uniqid(),
        ];

        try {
            $resp = $this->post('/transfer', $payload);

            if ($resp['success']) {
                return [
                    'success' => true,
                    'statusCode' => $resp['status'],
                    'data' => $resp['data'],
                    'error' => null,
                ];
            }

            return [
                'success' => false,
                'statusCode' => $resp['status'],
                'data' => $resp['data'],
                'error' => $resp['error'] ?? 'transfer_failed',
            ];
        } catch (\Throwable $e) {
            Log::error('MoMoService.transfer_error', ['message' => $e->getMessage(), 'payload' => $payload]);
            return ['success' => false, 'statusCode' => 0, 'data' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * Query a transaction by reference or provider id
     *
     * @param string $reference
     * @return array
     */
    public function queryTransaction(string $reference): array
    {
        try {
            $resp = $this->get('/transactions/'.$reference);
            return $resp;
        } catch (\Throwable $e) {
            Log::error('MoMoService.query_error', ['message' => $e->getMessage(), 'reference' => $reference]);
            return ['success' => false, 'statusCode' => 0, 'data' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * Make a POST request to the configured endpoint.
     *
     * @param string $path
     * @param array $payload
     * @return array
     */
    protected function post(string $path, array $payload = []): array
    {
        $url = rtrim($this->endpoint, '/') . $path;

        $headers = $this->buildHeaders();

        $response = Http::withHeaders($headers)
            ->timeout($this->timeout)
            ->post($url, $payload);

        return $this->normalizeResponse($response);
    }

    /**
     * Make a GET request to the configured endpoint.
     */
    protected function get(string $path, array $query = []): array
    {
        $url = rtrim($this->endpoint, '/') . $path;
        $headers = $this->buildHeaders();

        $response = Http::withHeaders($headers)
            ->timeout($this->timeout)
            ->get($url, $query);

        return $this->normalizeResponse($response);
    }

    protected function buildHeaders(): array
    {
        $h = [
            'Accept' => 'application/json',
        ];

        if (!empty($this->apiKey)) {
            $h['Authorization'] = 'Bearer '.$this->apiKey;
        }

        return $h;
    }

    protected function normalizeResponse($response): array
    {
        try {
            $status = $response->status();
            $body = $response->json();
        } catch (\Throwable $e) {
            return ['success' => false, 'status' => 0, 'data' => null, 'error' => 'invalid_response'];
        }

        $ok = $response->successful();

        return ['success' => $ok, 'status' => $status, 'data' => $body, 'error' => $ok ? null : ($body['message'] ?? 'request_failed')];
    }

    /**
     * Sanitize a phone number into digits-only format.
     * Adjust as needed for your country's mobile numbering plan.
     */
    public function sanitizePhone(string $phone): string
    {
        // remove non-digits
        $digits = preg_replace('/\D+/', '', $phone);

        // naive normalization: if number starts with 0 and length looks local (e.g. 10),
        // keep it. If it looks like missing country code, the application can adapt.
        return $digits;
    }

    public function maskPhone(string $phone): string
    {
        $d = $this->sanitizePhone($phone);
        $len = strlen($d);
        if ($len <= 4) return str_repeat('*', $len);
        return str_repeat('*', max(0, $len - 4)) . substr($d, -4);
    }
}

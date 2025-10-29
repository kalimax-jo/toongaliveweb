<?php

namespace App\Services\Momo;

use App\Services\MomoTokenService;
use Exception;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DisbursementClient
{
    public function __construct(private readonly MomoTokenService $tokenService)
    {
    }

    /**
     * Initiate a transfer (payout) to a beneficiary wallet.
     *
     * @return array{reference_id:string,response:Response}
     */
    public function transfer(array $payload, ?string $referenceId = null): array
    {
        $config = $this->config();
        $reference = $referenceId ?? (string) Str::uuid();
        $token = $this->tokenService->getToken(MomoTokenService::DISBURSEMENT);

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Reference-Id' => $reference,
            'X-Target-Environment' => config('services.momo.target_environment', 'sandbox'),
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
            'Content-Type' => 'application/json',
        ])->post($config['base_url'] . '/v1_0/transfer', $payload);

        if ($response->failed()) {
            throw new Exception("MoMo transfer failed: {$response->body()}");
        }

        return [
            'reference_id' => $reference,
            'response' => $response,
        ];
    }

    /**
     * Retrieve the status of a transfer.
     */
    public function getTransferStatus(string $referenceId): Response
    {
        $config = $this->config();
        $token = $this->tokenService->getToken(MomoTokenService::DISBURSEMENT);

        return Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Target-Environment' => config('services.momo.target_environment', 'sandbox'),
            'Ocp-Apim-Subscription-Key' => $config['primary_key'],
        ])->get($config['base_url'] . '/v1_0/transfer/' . $referenceId);
    }

    protected function config(): array
    {
        $config = config('services.momo.disbursement');

        if (!$config || empty($config['base_url'])) {
            throw new Exception('MoMo disbursement configuration is incomplete.');
        }

        return $config;
    }
}

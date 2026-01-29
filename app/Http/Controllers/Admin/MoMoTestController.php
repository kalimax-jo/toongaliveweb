<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Momo\CollectionClient;
use App\Services\Momo\DisbursementClient;
use App\Support\Msisdn;
use App\Services\MomoTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Ramsey\Uuid\Uuid;

class MoMoTestController extends Controller
{
    public function index(): \Illuminate\Contracts\View\View
    {
        return view('admin.payments.momo-test');
    }

    public function token(Request $request, MomoTokenService $tokenService): JsonResponse
    {
        $data = $request->validate([
            'channel' => 'required|in:collection,disbursement',
        ]);

        $token = $tokenService->getToken($data['channel']);

        return response()->json([
            'channel' => $data['channel'],
            'token' => $token,
        ]);
    }

    public function requestToPay(Request $request, CollectionClient $client): JsonResponse
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'msisdn' => ['required', 'regex:/^(?:\+?2507|07)\d{7,8}$/'],
            'external_id' => 'nullable|string|max:64',
        ]);

        try {
            $currency = config('services.momo.currency', 'RWF');
            $payload = [
                'amount' => $this->formatAmountForCurrency((float) $data['amount'], $currency),
                'currency' => $currency,
                'externalId' => $data['external_id'] ?: 'TEST-' . now()->format('YmdHis'),
                'payer' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => Msisdn::normalizeRwanda($data['msisdn']) ?? preg_replace('/\D+/', '', $data['msisdn']),
                ],
                'payerMessage' => 'Toonga payment test',
                'payeeNote' => 'Toonga MoMo',
            ];

            $reference = $client->requestToPay($payload);

            return response()->json([
                'reference_id' => $reference['reference_id'],
                'payload' => $payload,
                'status_code' => $reference['response']->status(),
            ], 202);
        } catch (\Throwable $exception) {
            Log::error('momo.test.requesttopay_failed', [
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'request' => 'Failed to send Request to Pay: ' . $exception->getMessage(),
            ]);
        }
    }

    public function requestStatus(Request $request, CollectionClient $client): JsonResponse
    {
        $data = $request->validate([
            'reference_id' => 'required|string|uuid',
        ]);

        try {
            $response = $client->getRequestStatus($data['reference_id']);

            return response()->json([
                'reference_id' => $data['reference_id'],
                'status_code' => $response->status(),
                'body' => $response->json(),
            ]);
        } catch (\Throwable $exception) {
            Log::error('momo.test.status_failed', [
                'reference_id' => $data['reference_id'],
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'reference_id' => 'Unable to fetch status: ' . $exception->getMessage(),
            ]);
        }
    }

    public function transfer(Request $request, DisbursementClient $client): JsonResponse
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'msisdn' => ['required', 'regex:/^(?:\+?2507|07)\d{7,8}$/'],
            'external_id' => 'nullable|string|max:64',
            'payer_message' => 'nullable|string|max:140',
            'payee_note' => 'nullable|string|max:140',
        ]);

        try {
            $currency = config('services.momo.currency', 'RWF');
            $payload = [
                'amount' => $this->formatAmountForCurrency((float) $data['amount'], $currency),
                'currency' => $currency,
                'externalId' => $data['external_id'] ?: 'PAYOUT-' . now()->format('YmdHis'),
                'payee' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => Msisdn::normalizeRwanda($data['msisdn']) ?? preg_replace('/\D+/', '', $data['msisdn']),
                ],
                'payerMessage' => $data['payer_message'] ?: 'Toonga payout test',
                'payeeNote' => $data['payee_note'] ?: 'Toonga payout',
            ];

            $reference = $client->transfer($payload);

            return response()->json([
                'reference_id' => $reference['reference_id'],
                'payload' => $payload,
                'status_code' => $reference['response']->status(),
            ], 202);
        } catch (\Throwable $exception) {
            Log::error('momo.test.transfer_failed', [
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'transfer' => 'Failed to send transfer: ' . $exception->getMessage(),
            ]);
        }
    }

    public function transferStatus(Request $request, DisbursementClient $client): JsonResponse
    {
        $data = $request->validate([
            'reference_id' => 'required|string|uuid',
        ]);

        try {
            $response = $client->getTransferStatus($data['reference_id']);

            return response()->json([
                'reference_id' => $data['reference_id'],
                'status_code' => $response->status(),
                'body' => $response->json(),
            ]);
        } catch (\Throwable $exception) {
            Log::error('momo.test.transfer_status_failed', [
                'reference_id' => $data['reference_id'],
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'reference_id' => 'Unable to fetch transfer status: ' . $exception->getMessage(),
            ]);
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

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Momo\CollectionClient;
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
            $payload = [
                'amount' => number_format($data['amount'], 2, '.', ''),
                'currency' => config('services.momo.currency', 'EUR'),
                'externalId' => $data['external_id'] ?: 'TEST-' . now()->format('YmdHis'),
                'payer' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => preg_replace('/\D+/', '', $data['msisdn']),
                ],
                'payerMessage' => 'Sandbox payment test',
                'payeeNote' => 'Toonga MoMo Sandbox',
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
}

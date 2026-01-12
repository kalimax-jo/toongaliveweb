<?php

namespace App\Http\Controllers;

use App\Services\MtnMomoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MtnMomoController extends Controller
{
    public function __construct(private readonly MtnMomoService $momo)
    {
    }

    public function requestPayment(Request $request): JsonResponse
    {
        $data = $request->validate([
            'msisdn' => ['required', 'string', 'min:8', 'max:20'],
            'amount' => ['required', 'numeric', 'min:0.1'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        $resp = $this->momo->requestToPay(
            $data['msisdn'],
            (float) $data['amount'],
            $data['currency'] ?? null
        );

        $status = $resp['status'] ?? 500;

        return response()->json($resp, $status >= 100 && $status < 600 ? $status : 500);
    }

    public function checkPaymentStatus(string $reference): JsonResponse
    {
        $resp = $this->momo->checkStatus($reference);
        $status = $resp['status'] ?? 500;

        return response()->json($resp, $status >= 100 && $status < 600 ? $status : 500);
    }
}

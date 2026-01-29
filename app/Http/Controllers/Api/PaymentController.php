<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\InitiateMoMoPaymentRequest;
use App\Jobs\ProcessVendorPayout;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\MomoPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function __construct(private readonly MomoPaymentService $momoPaymentService)
    {
    }

    /**
     * Initiate MTN MoMo Request-to-Pay for an order.
     */
    public function initiate(Order $order, InitiateMoMoPaymentRequest $request): JsonResponse
    {
        $payment = $this->momoPaymentService->initiatePayment($order, $request->msisdn());

        return response()->json([
            'message' => 'Payment initiated',
            'payment' => $payment->fresh(['transactions']),
        ], Response::HTTP_ACCEPTED);
    }

    /**
     * MTN callback endpoint.
     */
    public function callback(Request $request): JsonResponse
    {
        if (!app()->environment(['local', 'testing']) && !$request->isSecure()) {
            return response()->json(['status' => 'https_required'], Response::HTTP_FORBIDDEN);
        }

        $expectedToken = (string) (config('services.momo.callback_token') ?? '');
        if ($expectedToken !== '') {
            $providedToken = (string) ($request->header('X-Callback-Token')
                ?? $request->query('token')
                ?? $request->input('token'));

            if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
                return response()->json(['status' => 'forbidden'], Response::HTTP_FORBIDDEN);
            }
        }

        $this->momoPaymentService->handleCallback($request->all());

        return response()->json(['status' => 'acknowledged']);
    }

    /**
     * Fetch the status of a payment and related transactions.
     */
    public function status(Payment $payment): JsonResponse
    {
        return response()->json([
            'payment' => $payment->load(['transactions', 'order', 'vendor', 'user']),
        ]);
    }

    /**
     * Manually trigger vendor payout processing.
     */
    public function triggerVendorPayout(Payment $payment): JsonResponse
    {
        if ($payment->payment_type !== Payment::TYPE_VENDOR_SHARE) {
            return response()->json([
                'message' => 'Only vendor share payments can be disbursed',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        ProcessVendorPayout::dispatch($payment->id)->onQueue('payments');

        return response()->json([
            'message' => 'Vendor payout scheduled',
        ]);
    }
}

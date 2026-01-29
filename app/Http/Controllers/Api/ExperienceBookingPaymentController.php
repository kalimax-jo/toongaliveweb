<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Payments\ExperiencePaymentService;
use App\Services\Payments\MomoPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ExperienceBookingPaymentController extends Controller
{
    public function initiateMomo(Request $request, int $id, MomoPaymentService $momoPaymentService): JsonResponse
    {
        $data = $request->validate([
            'msisdn' => ['required', 'string'],
        ]);

        $booking = DB::table('experience_bookings')
            ->where('id', $id)
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], Response::HTTP_NOT_FOUND);
        }

        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }

        if ($booking->status === 'paid') {
            return response()->json(['message' => 'Booking already paid'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $payment = $momoPaymentService->initiateExperiencePayment($booking->id, $data['msisdn']);

        return response()->json([
            'message' => 'Payment initiated',
            'payment' => $payment->fresh(['transactions']),
        ], Response::HTTP_ACCEPTED);
    }

    public function payWithWallet(Request $request, int $id, ExperiencePaymentService $experiencePaymentService): JsonResponse
    {
        $booking = DB::table('experience_bookings')
            ->where('id', $id)
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], Response::HTTP_NOT_FOUND);
        }

        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }

        if ($booking->status === 'paid') {
            return response()->json(['message' => 'Booking already paid'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $result = $experiencePaymentService->completeBookingPayment($booking->id, [
            'provider' => 'wallet',
            'provider_reference' => 'WALLET-' . Str::upper(Str::random(10)),
            'amount' => $booking->total,
            'currency' => $booking->currency ?? 'RWF',
            'status' => 'success',
            'status_reason' => 'wallet_payment',
        ]);

        return response()->json([
            'message' => 'Booking paid via wallet',
            'result' => $result,
        ]);
    }
}

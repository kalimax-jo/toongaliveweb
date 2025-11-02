<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Vendor;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Services\MilesService;
use App\Services\Momo\CollectionClient;
use App\Models\Setting;

class PublicPayController extends Controller
{
    public function showForm()
    {
        $vendors = Vendor::orderBy('business_name')->get(['id','business_name','logo']);
        $currency = config('services.momo.currency', 'RWF') ?? 'RWF';
        return view('pay.toonga', compact('vendors', 'currency'));
    }

    public function pay(Request $request, MilesService $miles, CollectionClient $momo)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $data = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'amount' => 'required|numeric|min:100',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:mobile_money',
            'msisdn' => 'required_if:payment_method,mobile_money|string|min:8',
        ]);

        $user = Auth::user();
        $vendor = Vendor::findOrFail($data['vendor_id']);
        $amount = (float) $data['amount'];
        $currency = config('services.momo.currency', 'RWF') ?? 'RWF';

        return DB::transaction(function () use ($user, $vendor, $amount, $currency, $data, $momo) {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_ORDER,
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'amount' => $amount,
                'currency' => $currency,
                'status' => Payment::STATUS_PENDING,
                'payment_method' => Payment::METHOD_MOBILE_MONEY,
                'description' => 'Direct payment via Toonga (MoMo)',
                'metadata' => [
                    'source' => 'toonga_pay',
                    'note' => $data['note'] ?? null,
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $payment->update(['reference_number' => $payment->generateReferenceNumber()]);

            $txn = $payment->transactions()->create([
                'transaction_type' => PaymentTransaction::TYPE_CREDIT,
                'amount' => $amount,
                'currency' => $currency,
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Request To Pay initiated',
                'transaction_data' => [
                    'payer_msisdn' => preg_replace('/\D+/', '', $data['msisdn']),
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $txn->update(['reference_number' => $txn->generateReferenceNumber()]);

            $payload = [
                'amount' => number_format($amount, 2, '.', ''),
                'currency' => $currency,
                'externalId' => 'TOONGA-DIR-' . $payment->id,
                'payer' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => preg_replace('/\D+/', '', $data['msisdn']),
                ],
                'payerMessage' => 'Direct payment via Toonga',
                'payeeNote' => $vendor->business_name,
            ];

            try {
                $resp = $momo->requestToPay($payload);
                $payment->markAsProcessing();
                $payment->update([
                    'external_reference' => $resp['reference_id'],
                ]);
                $txn->update([
                    'external_transaction_id' => $resp['reference_id'],
                ]);
            } catch (\Throwable $e) {
                Log::error('toonga_pay.rtp_failed', ['error' => $e->getMessage()]);
                $payment->markAsFailed($e->getMessage());
                $txn->update([
                    'status' => PaymentTransaction::STATUS_FAILED,
                    'failure_reason' => $e->getMessage(),
                ]);
                return response()->json(['error' => 'Failed to initiate mobile money payment'], 500);
            }

            return response()->json([
                'message' => 'Payment initiated. Confirm on your phone.',
                'reference_id' => $payment->external_reference,
                'payment_id' => $payment->id,
                'status' => $payment->status,
            ], 202);
        });
    }
}

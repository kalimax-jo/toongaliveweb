<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Vendor;
use App\Models\Payment;
use App\Services\MilesService;
use App\Models\Setting;

class PublicPayController extends Controller
{
    public function showForm()
    {
        $vendors = Vendor::orderBy('business_name')->get(['id','business_name','logo']);
        $currency = config('services.momo.currency', 'RWF') ?? 'RWF';
        return view('pay.toonga', compact('vendors', 'currency'));
    }

    public function pay(Request $request, MilesService $miles)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $data = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'amount' => 'required|numeric|min:100',
            'note' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $vendor = Vendor::findOrFail($data['vendor_id']);
        $amount = (float) $data['amount'];

        $commissionRate = $vendor->commission_rate ?? (float) Setting::get('default_commission_rate', 10);
        $grossCommission = round($amount * ($commissionRate / 100), 2);
        $vendorShare = max(0.0, round($amount - $grossCommission, 2));

        DB::beginTransaction();
        try {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_ORDER,
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'amount' => $amount,
                'currency' => config('services.momo.currency', 'RWF') ?? 'RWF',
                'status' => Payment::STATUS_COMPLETED,
                'payment_method' => Payment::METHOD_MOBILE_MONEY,
                'description' => 'Direct payment via Toonga',
                'metadata' => [
                    'source' => 'toonga_pay',
                    'commission_rate' => $commissionRate,
                    'note' => $data['note'] ?? null,
                ],
            ]);

            if ($grossCommission > 0) {
                Payment::create([
                    'payment_type' => Payment::TYPE_COMMISSION,
                    'user_id' => $user->id,
                    'vendor_id' => $vendor->id,
                    'amount' => $grossCommission,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_COMPLETED,
                    'description' => 'Toonga commission for direct payment',
                    'metadata' => [ 'source_payment_id' => $payment->id ],
                ]);
            }

            if ($vendorShare > 0) {
                Payment::create([
                    'payment_type' => Payment::TYPE_VENDOR_SHARE,
                    'vendor_id' => $vendor->id,
                    'amount' => $vendorShare,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_PENDING,
                    'description' => 'Vendor payout for direct payment',
                    'metadata' => [ 'source_payment_id' => $payment->id ],
                ]);
            }

            $rate = (float) Setting::get('miles_conversion_rate', Setting::get('miles_to_currency_rate', 1000));
            $milesEarned = $rate > 0 ? (int) floor($amount / $rate) : 0;
            if ($milesEarned > 0) {
                $miles->addMiles($user->id, $milesEarned, 'Miles for Toonga direct payment', 'toonga_pay', $payment->id);
            }

            DB::commit();

            return response()->json([
                'message' => 'Payment recorded',
                'commission_rate' => $commissionRate,
                'commission_amount' => $grossCommission,
                'vendor_amount' => $vendorShare,
                'miles_earned' => $milesEarned,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('toonga_pay.failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to process payment'], 500);
        }
    }
}

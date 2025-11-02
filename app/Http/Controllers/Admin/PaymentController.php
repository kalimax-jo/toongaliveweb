<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\CommissionPayment;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Partner;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;

class PaymentController extends Controller
{
    public function index()
    {
        $siteSettings = Setting::getPublicSettings();
        return view('admin.payments', compact('siteSettings'));
    }

    public function getPayments(Request $request)
    {
        try {
            $query = Payment::with(['user', 'vendor', 'partner', 'order', 'transactions', 'commissionPayment']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('reference_number', 'like', "%{$search}%")
                      ->orWhere('external_reference', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', function($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                      })
                      ->orWhereHas('vendor', function($vendorQuery) use ($search) {
                          $vendorQuery->where('business_name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('partner', function($partnerQuery) use ($search) {
                          $partnerQuery->where('company_name', 'like', "%{$search}%");
                      });
                });
            }

            // Payment type filter
            if ($request->has('payment_type') && $request->payment_type !== 'all') {
                $query->where('payment_type', $request->payment_type);
            }

            // Status filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Date range filter
            if ($request->has('date_range') && $request->date_range !== 'all') {
                switch ($request->date_range) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->where('created_at', '>=', now()->startOfWeek());
                        break;
                    case 'month':
                        $query->where('created_at', '>=', now()->startOfMonth());
                        break;
                    case 'quarter':
                        $query->where('created_at', '>=', now()->startOfQuarter());
                        break;
                    case 'year':
                        $query->where('created_at', '>=', now()->startOfYear());
                        break;
                }
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_desc');
            switch ($sortBy) {
                case 'amount_desc':
                    $query->orderByDesc('amount');
                    break;
                case 'amount_asc':
                    $query->orderBy('amount');
                    break;
                case 'status_asc':
                    $query->orderBy('status');
                    break;
                case 'status_pending':
                    $query->orderByRaw("FIELD(status, 'pending','processing','completed','failed','cancelled')");
                    break;
                case 'created_desc':
                    $query->orderByDesc('created_at');
                    break;
                case 'created_asc':
                    $query->orderBy('created_at');
                    break;
                default:
                    $query->orderByDesc('created_at');
            }

            $perPage = $request->get('per_page', 20);
            $payments = $query->paginate($perPage);

            // Add computed fields to each payment
            $payments->getCollection()->transform(function ($payment) {
                // Ensure appended/computed attributes are available in the JSON response
                $payment->status_badge = $payment->status_badge;
                $payment->payment_type_badge = $payment->payment_type_badge;
                $payment->recipient_name = $payment->recipient_name;
                $payment->formatted_amount = $payment->formatted_amount;
                $payment->can_be_processed = $payment->canBeProcessed();
                $payment->can_be_cancelled = $payment->canBeCancelled();
                $payment->currency = $payment->currency ?? config('services.momo.currency', 'RWF');

                if (is_string($payment->metadata)) {
                    $decoded = json_decode($payment->metadata, true);
                    $payment->metadata = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }

                return $payment;
            });

            return response()->json($payments);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load payments'], 500);
        }
    }

    public function getAnalytics(Request $request)
    {
        try {
            $currency = config('services.momo.currency', 'RWF');

            return response()->json([
                'currency' => $currency,
                'total_cashback' => Payment::cashback()->sum('amount'),
                'cashback_count' => Payment::cashback()->count(),
                'total_commission' => Payment::commission()->sum('amount'),
                'commission_count' => Payment::commission()->count(),
                'total_vendor_share' => Payment::vendorShare()->sum('amount'),
                'vendor_share_count' => Payment::vendorShare()->count(),
                'total_order_amount' => Payment::orderPayments()->sum('amount'),
                'order_payment_count' => Payment::orderPayments()->count(),
                'pending_count' => Payment::pending()->count(),
                'pending_amount' => Payment::pending()->sum('amount'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load analytics'], 500);
        }
    }

    public function show($id)
    {
        try {
            $payment = Payment::with(['user', 'vendor', 'partner', 'order', 'transactions', 'commissionPayment'])
                ->findOrFail($id);
                
            $payment->status_badge = $payment->status_badge;
            $payment->payment_type_badge = $payment->payment_type_badge;
            $payment->recipient_name = $payment->recipient_name;
            $payment->formatted_amount = $payment->formatted_amount;
            
            return response()->json($payment);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment not found'], 404);
        }
    }

    public function processPayment(Request $request, $id)
    {
        try {
            $payment = Payment::findOrFail($id);
            
            if (!$payment->canBeProcessed()) {
                return response()->json(['error' => 'Payment cannot be processed'], 400);
            }

            DB::beginTransaction();

            $payment->markAsProcessing();

            // Create transaction record
            $transaction = PaymentTransaction::create([
                'payment_id' => $payment->id,
                'transaction_type' => PaymentTransaction::TYPE_CREDIT,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Payment processing initiated',
                'reference_number' => 'TXN-' . time() . '-' . $payment->id
            ]);

            // Simulate payment processing logic here
            // In a real application, you would integrate with payment gateways
            
            // For demo purposes, mark as completed
            $payment->markAsCompleted();
            $transaction->update(['status' => PaymentTransaction::STATUS_COMPLETED]);

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'payment' => $payment->fresh(['user', 'vendor', 'partner'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to process payment'], 500);
        }
    }

    public function cancelPayment(Request $request, $id)
    {
        try {
            $payment = Payment::findOrFail($id);

            if (!$payment->canBeCancelled()) {
                return response()->json(['error' => 'Payment cannot be cancelled'], 400);
            }

            $previous = $payment->status;
            $payment->update([
                'status' => Payment::STATUS_CANCELLED,
                'failure_reason' => $request->input('reason')
            ]);
            if (\Schema::hasTable('payment_status_logs')) {
                $payment->statusLogs()->create([
                    'from_status' => $previous,
                    'to_status' => Payment::STATUS_CANCELLED,
                    'context' => 'cancelPayment',
                    'message' => $request->input('reason'),
                    'metadata' => null,
                ]);
            }

            return response()->json([
                'message' => 'Payment cancelled successfully',
                'payment' => $payment->fresh(['user', 'vendor', 'partner'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to cancel payment'], 500);
        }
    }

    public function bulkProcessPayments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'exists:payments,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $processedCount = 0;
            $failedCount = 0;

            foreach ($request->payment_ids as $paymentId) {
                $payment = Payment::find($paymentId);
                
                if ($payment && $payment->canBeProcessed()) {
                    $payment->markAsProcessing();
                    $payment->markAsCompleted(); // Simplified for demo
                    $processedCount++;
                } else {
                    $failedCount++;
                }
            }

            return response()->json([
                'message' => "Processed {$processedCount} payments successfully",
                'processed' => $processedCount,
                'failed' => $failedCount
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to process bulk payments'], 500);
        }
    }

    public function createCashbackPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_CASHBACK,
                'reference_number' => 'CB' . time(),
                'user_id' => $request->user_id,
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'currency' => 'RWF',
                'status' => Payment::STATUS_PENDING,
                'description' => $request->description ?: 'Cashback payment'
            ]);

            return response()->json([
                'message' => 'Cashback payment created successfully',
                'payment' => $payment->fresh(['user'])
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create cashback payment'], 500);
        }
    }

    public function createCommissionPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'partner_id' => 'nullable|exists:partners,id',
            'amount' => 'required|numeric|min:0',
            'commission_type' => 'required|string',
            'description' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $payment = Payment::create([
                'payment_type' => Payment::TYPE_COMMISSION,
                'reference_number' => 'COM' . time(),
                'partner_id' => $request->partner_id,
                'amount' => $request->amount,
                'currency' => 'RWF',
                'status' => Payment::STATUS_PENDING,
                'description' => $request->description ?: 'Commission payment'
            ]);

            // Create commission details
            CommissionPayment::create([
                'payment_id' => $payment->id,
                'commission_type' => $request->commission_type,
                'commission_rate' => $request->commission_rate ?? 0,
                'base_amount' => $request->base_amount ?? $request->amount,
                'commission_amount' => $request->amount,
                'calculation_method' => $request->calculation_method ?? 'fixed'
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Commission payment created successfully',
                'payment' => $payment->fresh(['partner', 'commissionPayment'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create commission payment'], 500);
        }
    }

    public function createVendorSharePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|exists:vendors,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_VENDOR_SHARE,
                'reference_number' => 'VS' . time(),
                'vendor_id' => $request->vendor_id,
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'currency' => 'RWF',
                'status' => Payment::STATUS_PENDING,
                'description' => $request->description ?: 'Vendor share payment'
            ]);

            return response()->json([
                'message' => 'Vendor payment created successfully',
                'payment' => $payment->fresh(['vendor'])
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create vendor payment'], 500);
        }
    }

    private function getMonthlyTrends()
    {
        $trends = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $trends[] = [
                'month' => $date->format('M Y'),
                'total' => Payment::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('amount'),
                'count' => Payment::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count()
            ];
        }
        return $trends;
    }

    private function getTopRecipients()
    {
        $cashbackRecipients = Payment::cashback()
            ->with('user')
            ->select('user_id', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as payment_count'))
            ->groupBy('user_id')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get()
            ->map(function($payment) {
                return [
                    'name' => $payment->user ? $payment->user->name : 'Unknown',
                    'type' => 'Customer',
                    'total_amount' => $payment->total_amount,
                    'payment_count' => $payment->payment_count
                ];
            });

        $vendorRecipients = Payment::vendorShare()
            ->with('vendor')
            ->select('vendor_id', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as payment_count'))
            ->groupBy('vendor_id')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get()
            ->map(function($payment) {
                return [
                    'name' => $payment->vendor ? $payment->vendor->business_name : 'Unknown',
                    'type' => 'Vendor',
                    'total_amount' => $payment->total_amount,
                    'payment_count' => $payment->payment_count
                ];
            });

        return $cashbackRecipients->merge($vendorRecipients)->sortByDesc('total_amount')->take(10)->values();
    }
}

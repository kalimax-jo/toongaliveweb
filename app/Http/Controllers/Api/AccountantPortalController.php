<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccountantAccessRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountantPortalController extends Controller
{
    protected function approvalWindowHours(): int
    {
        return (int) config('services.accountant.approval_hours', 4);
    }

    protected function requireActiveApproval()
    {
        $user = auth()->user();
        $approval = AccountantAccessRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('approved_at')
            ->first();

        if (!$approval) {
            abort(403, 'Approval required before accessing finance data.');
        }

        return $approval;
    }

    public function approvalStatus()
    {
        $user = auth()->user();
        $latest = AccountantAccessRequest::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'status' => $latest?->status ?? 'none',
            'approved_at' => $latest?->approved_at,
            'expires_at' => $latest?->expires_at,
            'reason' => $latest?->reason,
            'remaining_minutes' => $latest && $latest->expires_at
                ? max(0, $latest->expires_at->diffInMinutes(now(), false) * -1)
                : null,
        ]);
    }

    public function requestApproval(Request $request)
    {
        $user = auth()->user();

        AccountantAccessRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->update([
                'status' => 'revoked',
                'expires_at' => now(),
            ]);

        $access = AccountantAccessRequest::create([
            'user_id' => $user->id,
            'status' => 'approved',
            'reason' => $request->input('reason'),
            'approved_at' => now(),
            'expires_at' => now()->addHours($this->approvalWindowHours()),
        ]);

        return response()->json([
            'message' => 'Approval granted.',
            'request' => $access,
        ], 201);
    }

    public function overview(Request $request)
    {
        $this->requireActiveApproval();

        $stats = [
            'total_products' => Product::count(),
            'active_vendors' => Vendor::where('status', 'approved')->count(),
            'pending_payouts' => (float) Payment::whereIn('status', ['pending', 'processing'])->sum('amount'),
            'completed_payments' => (float) Payment::where('status', 'completed')->sum('amount'),
        ];

        $recentPayments = Payment::orderByDesc('completed_at')
            ->limit(10)
            ->get(['id','payment_type','status','amount','currency','payment_method','completed_at','vendor_id']);

        $topProducts = OrderItem::select('order_items.product_id', DB::raw('COALESCE(MAX(order_items.product_name), MAX(products.name)) as name'), DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.total) as revenue'))
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->groupBy('order_items.product_id')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                return [
                    'product_id' => $row->product_id,
                    'name' => $row->name,
                    'qty' => (int) $row->qty,
                    'revenue' => (float) $row->revenue,
                ];
            });

        return response()->json([
            'stats' => $stats,
            'recent_payments' => $recentPayments,
            'top_products' => $topProducts,
        ]);
    }

    public function payments(Request $request)
    {
        $this->requireActiveApproval();

        $query = Payment::orderByDesc('created_at');

        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $type = strtolower((string) $request->get('type', ''));
        if ($type && $type !== 'all') {
            $query->where('payment_type', $type);
        }

        if ($request->filled('search')) {
            $term = trim($request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('reference_number', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $perPage = min(100, max(10, (int) $request->get('per_page', 25)));
        $payments = $query->paginate($perPage);

        return response()->json(['payments' => $payments]);
    }
}

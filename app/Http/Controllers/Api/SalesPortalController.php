<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\Payment;
use App\Models\VendorContract;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SalesPortalController extends Controller
{
    public function me()
    {
        $u = auth()->user();
        if (!$u) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        return response()->json([
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role,
        ]);
    }

    public function overview()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_vendors' => Vendor::count(),
            'total_orders' => Order::count(),
            'total_payments' => Payment::count(),
            'signed_contracts' => VendorContract::whereIn('status', ['signed','uploaded','approved'])->count(),
        ];

        $recentProducts = Product::orderByDesc('created_at')
            ->limit(10)
            ->get(['id','name','price','vendor_id','created_at']);

        $recentVendors = Vendor::where('status', 'approved')
            ->orderByDesc('approved_at')
            ->limit(10)
            ->get(['id','business_name','email','phone','status','approved_at','created_at']);

        $recentOrders = Order::orderByDesc('created_at')
            ->limit(10)
            ->get(['id','order_number','total_amount','status','payment_status','created_at']);

        $recentPayments = Payment::completed()
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get(['id','payment_type','amount','currency','status','payment_method','completed_at']);

        $contracts = VendorContract::with('vendor')
            ->whereIn('status', ['signed','uploaded','approved'])
            ->orderByDesc('contract_signed_at')
            ->limit(10)
            ->get(['id','vendor_id','status','contract_signed_at','contract_uploaded_at','contract_approved_at']);

        return response()->json([
            'stats' => $stats,
            'recent' => [
                'products' => $recentProducts,
                'vendors' => $recentVendors,
                'orders' => $recentOrders,
                'payments' => $recentPayments,
                'contracts' => $contracts,
            ]
        ]);
    }

    // Products
    public function products(Request $request)
    {
        $query = Product::query()->with(['vendor','category']);
        if ($request->has('vendor_id')) {
            $query->where('vendor_id', (int)$request->vendor_id);
        }
        $perPage = max(1, (int) $request->get('per_page', 20));
        $products = $query->orderByDesc('created_at')->paginate($perPage);
        return response()->json(['products' => $products]);
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::random(6),
            'price' => $validated['price'],
            'vendor_id' => $validated['vendor_id'],
            'category_id' => $validated['category_id'],
            'description' => $request->input('description'),
        ];

        // Ensure newly created product is NOT auto-approved
        try {
            if (Schema::hasColumn('products', 'status')) {
                $data['status'] = 'pending';
            }
            if (Schema::hasColumn('products', 'approval_status')) {
                $data['approval_status'] = 'pending';
            }
            if (Schema::hasColumn('products', 'is_active')) {
                $data['is_active'] = false;
            }
            if (Schema::hasColumn('products', 'product_status')) {
                $data['product_status'] = 'inactive';
            }
        } catch (\Throwable $e) { /* ignore schema differences */ }

        $product = Product::create($data);

        return response()->json(['message' => 'Product created (pending approval)', 'product' => $product], 201);
    }

    // Vendors
    public function vendors(Request $request)
    {
        $query = Vendor::query();

        // Vendor status filter
        $status = strtolower(trim((string) $request->get('status', '')));
        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        // Contract status filter (latest contract status)
        $contractStatus = strtolower(trim((string) $request->get('contract_status', '')));
        if ($contractStatus !== '' && $contractStatus !== 'all') {
            if ($contractStatus === 'none') {
                $query->doesntHave('contracts');
            } else {
                // Vendors that have at least one contract with the given status
                $query->whereHas('contracts', function ($q) use ($contractStatus) {
                    $q->where('status', $contractStatus);
                });
            }
        }

        // Eager-load latest contract for quick display
        $query->with(['contracts' => function ($q) {
            $q->orderByDesc('contract_signed_at')
              ->orderByDesc('contract_uploaded_at')
              ->orderByDesc('contract_approved_at')
              ->orderByDesc('id')
              ->limit(1);
        }]);

        $perPage = max(1, (int) $request->get('per_page', 20));
        $vendors = $query->orderByDesc('created_at')->paginate($perPage);

        // Map a simple contract_status attribute for the first (latest) contract
        $vendors->getCollection()->transform(function ($v) {
            $contracts = method_exists($v, 'getRelation') ? ($v->getRelation('contracts') ?? collect()) : collect();
            $latest = $contracts->first();
            $v->contract_status = $latest->status ?? null;
            $v->contract_signed_at = $latest->contract_signed_at ?? null;
            $v->contract_approved_at = $latest->contract_approved_at ?? null;
            $v->latest_contract_id = $latest->id ?? null;
            // Provide a download URL for approved contracts (Sales route)
            if (!empty($latest) && strtolower((string) ($latest->status ?? '')) === 'approved') {
                $v->contract_download_url = url('/sales/contracts/'.$latest->id.'/download');
            } else {
                $v->contract_download_url = null;
            }
            // Provide a view URL for the latest contract if a token exists
            if (!empty($latest) && !empty($latest->contract_token)) {
                try { $v->contract_view_url = route('contract.show', $latest->contract_token); }
                catch (\Throwable $e) { $v->contract_view_url = url('/contract/'.$latest->contract_token); }
            } else {
                $v->contract_view_url = null;
            }
            if (method_exists($v, 'unsetRelation')) {
                $v->unsetRelation('contracts');
            }
            return $v;
        });

        return response()->json(['vendors' => $vendors]);
    }

    public function storeVendor(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $vendor = Vendor::create([
            'business_name' => $validated['business_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'category_id' => $validated['category_id'],
            'address' => $request->input('address'),
            'description' => $request->input('description'),
            'website' => $request->input('website'),
            'status' => 'pending',
            'commission_rate' => 15,
        ]);

        return response()->json(['message' => 'Vendor created (pending approval)', 'vendor' => $vendor], 201);
    }

    // Orders / Payments / Contracts
    public function orders(Request $request)
    {
        $orders = Order::orderByDesc('created_at')->paginate((int)$request->get('per_page', 20));
        return response()->json(['orders' => $orders]);
    }

    public function payments(Request $request)
    {
        $payments = Payment::orderByDesc('created_at')->paginate((int)$request->get('per_page', 20));
        return response()->json(['payments' => $payments]);
    }

    public function contractsSigned(Request $request)
    {
        $contracts = VendorContract::with('vendor')
            ->whereIn('status', ['signed','uploaded','approved'])
            ->orderByDesc('contract_signed_at')
            ->paginate((int)$request->get('per_page', 20));
        return response()->json(['contracts' => $contracts]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SalesTicket;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\Payment;
use App\Models\UserMiles;
use App\Models\Setting;
use App\Models\VendorContract;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\ProductAttributeValue;
use App\Models\AttributeOption;
use App\Models\ProductReview;
use Illuminate\Support\Facades\DB;
use App\Models\Partner;
use App\Models\PartnerOffer;
use App\Models\Reel;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Mail\VendorContractMail;
use Illuminate\Validation\Rule;
use App\Models\Subcategory;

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
            'avatar_url' => $this->avatarUrl($u),
        ]);
    }

    public function profile()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $data = $user->only(['id', 'name', 'email', 'phone', 'bio', 'role', 'last_login_at']);
        $data['avatar_url'] = $this->avatarUrl($user);

        return response()->json(['user' => $data]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:50',
            'bio' => 'nullable|string|max:500',
            'password' => 'nullable|confirmed|min:8',
            'avatar' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->fill($data);
        $user->save();

        $fresh = $user->fresh();
        $response = $fresh->only(['id', 'name', 'email', 'phone']);
        $response['avatar_url'] = $this->avatarUrl($fresh);

        return response()->json([
            'message' => 'Profile updated.',
            'user' => $response,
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
        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where('name', 'like', "%{$term}%");
        }
        $perPage = max(1, (int) $request->get('per_page', 20));
        $products = $query->orderByDesc('created_at')->paginate($perPage);
        return response()->json(['products' => $products]);
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['nullable','string','max:255', Rule::unique('products', 'slug')],
            'sku' => ['nullable','string','max:255', Rule::unique('products', 'sku')],
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'quantity' => 'nullable|integer|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'featured' => 'nullable|boolean',
            'cashback_enabled' => 'nullable|boolean',
            'cashback_percentage' => 'nullable|numeric|min:0|max:100',
            'miles_enabled' => 'nullable|boolean',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url',
            'attribute_values' => 'nullable|array',
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']).'-'.Str::random(6);
        $quantity = $validated['quantity'] ?? null;
        $imageUrls = collect($request->input('image_urls', []))
            ->filter(fn ($url) => is_string($url) && trim($url) !== '')
            ->values()
            ->all();

        $payload = [
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $validated['sku'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'vendor_id' => $validated['vendor_id'],
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'description' => $validated['description'],
            'short_description' => $request->input('short_description'),
            'commission_rate' => $validated['commission_rate'] ?? null,
            'quantity' => $quantity,
            'stock_quantity' => $quantity,
            'featured' => $request->boolean('featured', false),
            'cashback_enabled' => $request->boolean('cashback_enabled', false),
            'cashback_percentage' => $validated['cashback_percentage'] ?? null,
            'miles_enabled' => $request->boolean('miles_enabled', false),
            'status' => 'pending',
            'approval_status' => 'pending',
        ];

        if (!empty($imageUrls)) {
            $payload['images'] = $imageUrls;
            if (Schema::hasColumn('products', 'featured_image')) {
                $payload['featured_image'] = $imageUrls[0];
            }
        }

        $payload = Product::filterAttributesForSave($payload);
        $product = Product::create($payload);
        $this->markProductAsPending($product);
        $this->syncProductAttributes($product, $request->input('attribute_values'));

        return response()->json(['message' => 'Product created (pending approval)', 'product' => $product], 201);
    }

    public function storeProductReview(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:2048',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $review = ProductReview::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'] ?? null,
            'status' => 'approved',
        ]);

        $this->refreshProductReviewStats($product);

        return response()->json([
            'message' => 'Review saved.',
            'review' => $review,
            'product' => [
                'rating' => $product->rating,
                'reviews_count' => $product->reviews_count,
            ],
        ], 201);
    }

    public function showProduct(Product $product)
    {
        $product->loadMissing(['vendor', 'category', 'subcategory', 'attributeValues']);

        $response = $product->toArray();
        $response['image_urls'] = $this->extractProductImageList($product);

        return response()->json([
            'product' => $response,
            'attribute_values' => $this->buildAttributeValuePayload($product),
        ]);
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['nullable','string','max:255', Rule::unique('products', 'slug')->ignore($product->id)],
            'sku' => ['nullable','string','max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'quantity' => 'nullable|integer|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'featured' => 'nullable|boolean',
            'cashback_enabled' => 'nullable|boolean',
            'cashback_percentage' => 'nullable|numeric|min:0|max:100',
            'miles_enabled' => 'nullable|boolean',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url',
            'attribute_values' => 'nullable|array',
        ]);

        $imageUrls = collect($request->input('image_urls', []))
            ->filter(fn ($url) => is_string($url) && trim($url) !== '')
            ->values()
            ->all();

        $slug = $validated['slug'] ?? $product->slug;
        if (!$slug) {
            $slug = Str::slug($validated['name']).'-'.Str::random(6);
        }

        $quantity = $validated['quantity'] ?? $product->quantity;

        $payload = [
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $validated['sku'] ?? $product->sku,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'vendor_id' => $validated['vendor_id'],
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'description' => $validated['description'],
            'short_description' => $request->input('short_description', $product->short_description),
            'commission_rate' => $validated['commission_rate'] ?? $product->commission_rate,
            'quantity' => $quantity,
            'stock_quantity' => $quantity,
            'featured' => $request->boolean('featured', false),
            'cashback_enabled' => $request->boolean('cashback_enabled', false),
            'cashback_percentage' => $validated['cashback_percentage'] ?? null,
            'miles_enabled' => $request->boolean('miles_enabled', false),
            'status' => 'pending',
            'approval_status' => 'pending',
        ];

        if (Schema::hasColumn('products', 'approved_at')) {
            $payload['approved_at'] = null;
        }
        if (Schema::hasColumn('products', 'approved_by')) {
            $payload['approved_by'] = null;
        }

        if (!empty($imageUrls)) {
            $payload['images'] = $imageUrls;
            if (Schema::hasColumn('products', 'featured_image')) {
                $payload['featured_image'] = $imageUrls[0];
            }
        }

        $payload = Product::filterAttributesForSave($payload);

        DB::transaction(function () use ($product, $payload, $request) {
            $product->fill($payload);
            $product->save();
            $this->syncProductAttributes($product, $request->input('attribute_values'));
            $this->markProductAsPending($product);
        });

        return response()->json([
            'message' => 'Product updated and sent for approval.',
            'product' => $product->fresh(),
        ]);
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

    public function vendorDetail($vendorId)
    {
        $vendor = Vendor::with([
            'category:id,name',
            'categories:id,name',
            'user:id,name,email,phone,role,is_active,last_login_at',
            'momoAccounts:id,vendor_id,name,provider,phone,is_default',
        ])->findOrFail($vendorId);

        $productBase = Product::query()->where('vendor_id', $vendor->id);
        $totalProducts = (clone $productBase)->count();
        $activeProducts = (clone $productBase)->whereProductStatus('active')->count();

        $orderBase = Order::query()->where('vendor_id', $vendor->id);
        $ordersTotal = (clone $orderBase)->count();
        $paidOrders = (clone $orderBase)->where('payment_status', 'paid')->count();
        $cancelledOrders = (clone $orderBase)->where('status', 'cancelled')->count();
        $revenueTotal = (clone $orderBase)->where('payment_status', 'paid')->sum('total_amount');
        $commissionTotal = Schema::hasColumn('orders', 'commission_amount')
            ? (clone $orderBase)->sum('commission_amount')
            : null;

        $metrics = [
            'products_total' => $totalProducts,
            'products_active' => $activeProducts,
            'orders_total' => $ordersTotal,
            'orders_paid' => $paidOrders,
            'orders_cancelled' => $cancelledOrders,
            'revenue_total' => (float) $revenueTotal,
            'commission_total' => $commissionTotal !== null ? (float) $commissionTotal : null,
        ];

        $recentOrders = (clone $orderBase)
            ->select('id', 'order_number', 'status', 'payment_status', 'total_amount', 'commission_amount', 'vendor_amount', 'created_at')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'total_amount' => (float) ($order->total_amount ?? 0),
                    'commission_amount' => $order->commission_amount !== null ? (float) $order->commission_amount : null,
                    'vendor_amount' => $order->vendor_amount !== null ? (float) $order->vendor_amount : null,
                    'created_at' => optional($order->created_at)->toDateTimeString(),
                ];
            });

        $productColumns = ['id', 'name', 'price', 'sku', 'created_at'];
        if (Schema::hasColumn('products', 'approval_status')) {
            $productColumns[] = 'approval_status';
        }
        if (Schema::hasColumn('products', 'product_status')) {
            $productColumns[] = 'product_status';
        }

        $recentProducts = (clone $productBase)
            ->select($productColumns)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => (float) ($product->price ?? 0),
                    'approval_status' => $product->approval_status ?? null,
                    'product_status' => $product->product_status ?? null,
                    'created_at' => optional($product->created_at)->toDateTimeString(),
                ];
            });

        $latestContract = $vendor->contracts()
            ->orderByDesc('contract_signed_at')
            ->orderByDesc('contract_uploaded_at')
            ->orderByDesc('id')
            ->first();

        $contractPayload = null;
        if ($latestContract) {
            $contractPayload = [
                'id' => $latestContract->id,
                'status' => $latestContract->status,
                'contract_signed_at' => optional($latestContract->contract_signed_at)->toDateTimeString(),
                'contract_uploaded_at' => optional($latestContract->contract_uploaded_at)->toDateTimeString(),
                'contract_approved_at' => optional($latestContract->contract_approved_at)->toDateTimeString(),
                'contract_token' => $latestContract->contract_token,
                'view_url' => null,
                'download_url' => null,
            ];

            if (!empty($latestContract->contract_token)) {
                try {
                    $contractPayload['view_url'] = route('contract.show', $latestContract->contract_token);
                } catch (\Throwable $e) {
                    $contractPayload['view_url'] = url('/contract/'.$latestContract->contract_token);
                }
            }

            if (strtolower((string) $latestContract->status) === 'approved') {
                $contractPayload['download_url'] = url('/sales/contracts/'.$latestContract->id.'/download');
            }
        }

        $vendorPayload = [
            'id' => $vendor->id,
            'business_name' => $vendor->business_name,
            'contact_name' => $vendor->contact_name,
            'email' => $vendor->email,
            'phone' => $vendor->phone,
            'commission_rate' => $vendor->commission_rate !== null ? (float) $vendor->commission_rate : null,
            'address' => $vendor->address,
            'description' => $vendor->description,
            'website' => $vendor->website,
            'status' => $vendor->status,
            'approved_at' => optional($vendor->approved_at)->toDateTimeString(),
            'created_at' => optional($vendor->created_at)->toDateTimeString(),
            'logo_url' => $vendor->logo_url,
            'has_momo_payout' => (bool) $vendor->has_momo_payout,
            'preferred_momo' => $vendor->preferred_momo,
            'category' => $vendor->category ? [
                'id' => $vendor->category->id,
                'name' => $vendor->category->name,
            ] : null,
            'categories' => $vendor->categories->map(function ($cat) {
                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'is_primary' => (bool) ($cat->pivot->is_primary ?? false),
                ];
            })->values(),
        ];

        $userPayload = null;
        if ($vendor->user) {
            $userPayload = [
                'id' => $vendor->user->id,
                'name' => $vendor->user->name,
                'email' => $vendor->user->email,
                'phone' => $vendor->user->phone,
                'role' => $vendor->user->role,
                'is_active' => (bool) $vendor->user->is_active,
                'last_login_at' => optional($vendor->user->last_login_at)->toDateTimeString(),
            ];
        }

        $momoAccounts = $vendor->momoAccounts->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->name,
                'provider' => $account->provider,
                'phone' => $account->phone,
                'is_default' => (bool) $account->is_default,
            ];
        })->values();

        return response()->json([
            'vendor' => $vendorPayload,
            'user' => $userPayload,
            'metrics' => $metrics,
            'latest_contract' => $contractPayload,
            'momo_accounts' => $momoAccounts,
            'recent_orders' => $recentOrders,
            'recent_products' => $recentProducts,
        ]);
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
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'primary_category_id' => 'nullable|exists:categories,id',
            'logo' => 'nullable|image|max:4096',
            'logo_url' => 'nullable|url',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('vendors/logos', 'public');
        } elseif ($request->filled('logo_url')) {
            $logoPath = $request->input('logo_url');
        }

        $user = User::where('email', $validated['email'])->first();
        if (!$user) {
            $user = User::create([
                'name' => $validated['contact_name'],
                'email' => $validated['email'],
                'password' => Hash::make(Str::random(12)),
                'role' => 'vendor',
                'is_active' => true,
            ]);
        } else {
            if ($user->role !== 'vendor') {
                $user->role = 'vendor';
                $user->save();
            }
        }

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
            'commission_rate' => $validated['commission_rate'] ?? 15,
            'logo' => $logoPath,
            'user_id' => $user->id,
        ]);

        try {
            $contract = $vendor->contracts()->create([
                'contract_token' => Str::random(64),
                'status' => 'pending',
                'contract_data' => [
                    'vendor_name' => $vendor->business_name,
                    'contact_name' => $vendor->contact_name,
                    'email' => $vendor->email,
                    'commission_rate' => $vendor->commission_rate,
                ],
                'expires_at' => now()->addDays(7),
            ]);

            try {
                Mail::to($vendor->email)->send(new VendorContractMail($vendor, $contract));
            } catch (\Throwable $e) {
                \Log::error('sales.vendor.contract_email_failed', [
                    'vendor_id' => $vendor->id,
                    'error' => $e->getMessage(),
                ]);
            }
        } catch (\Throwable $e) {
            \Log::warning('sales.vendor.contract_create_failed', [
                'vendor_id' => $vendor->id,
                'error' => $e->getMessage(),
            ]);
        }

        if (!empty($validated['category_ids']) && method_exists($vendor, 'categories')) {
            $attach = [];
            foreach ($validated['category_ids'] as $cid) {
                $attach[$cid] = [
                    'is_primary' => (($validated['primary_category_id'] ?? null) == $cid)
                ];
            }
            try {
                $vendor->categories()->sync($attach);
            } catch (\Throwable $e) {
                // Ignore sync issues for legacy installs
            }
        }

        return response()->json([
            'message' => 'Vendor created (pending approval)',
            'vendor' => $vendor->fresh()->loadMissing('categories')
        ], 201);
    }

    // Partners
    public function partners(Request $request)
    {
        $query = Partner::query();

        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('company_name', 'like', "%{$term}%")
                    ->orWhere('contact_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $partners = $query->orderByDesc('created_at')
            ->paginate((int) $request->get('per_page', 20));

        return response()->json(['partners' => $partners]);
    }

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:partners,email',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $partner = Partner::create([
            'company_name' => $validated['company_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'description' => $request->input('description'),
            'website' => $request->input('website'),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Partner created (pending approval)',
            'partner' => $partner,
        ], 201);
    }

    // Orders / Payments / Contracts
    public function orders(Request $request)
    {
        $status = strtolower(trim((string) $request->get('status', '')));
        $query = Order::orderByDesc('created_at');
        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where('order_number', 'like', "%{$term}%");
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        $perPage = (int)$request->get('per_page', 20);
        $orders = $query->paginate($perPage);

        $metrics = Order::selectRaw('COUNT(*) as total_orders, SUM(total_amount) as total_revenue, AVG(total_amount) as avg_order_value')->first();
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->mapWithKeys(function ($count, $key) {
                return [strtolower((string) $key) => (int) $count];
            });

        $pendingCount = $statusCounts->get('pending', 0);
        $completedStatuses = ['completed', 'fulfilled', 'delivered'];
        $cancelledStatuses = ['cancelled', 'failed', 'refunded'];
        $completedCount = $statusCounts->only($completedStatuses)->sum();
        $cancelledCount = $statusCounts->only($cancelledStatuses)->sum();

        return response()->json([
            'orders' => $orders,
            'summary' => [
                'total_orders' => (int) ($metrics->total_orders ?? 0),
                'pending_orders' => (int) $pendingCount,
                'completed_orders' => (int) $completedCount,
                'cancelled_orders' => (int) $cancelledCount,
                'total_revenue' => (float) ($metrics->total_revenue ?? 0),
                'avg_order_value' => (float) ($metrics->avg_order_value ?? 0),
            ],
            'status_breakdown' => $statusCounts,
        ]);
    }

    public function payments(Request $request)
    {
        $query = Payment::with('order:id,order_number')->orderByDesc('created_at');
        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        $type = strtolower((string) $request->get('type', ''));
        if ($type && $type !== 'all') {
            $query->where('payment_type', $type);
        }
        $type = strtolower((string) $request->get('type', ''));
        if ($type && $type !== 'all') {
            $query->where('payment_type', $type);
        }
        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('reference_number', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('external_reference', 'like', "%{$term}%");
            });
        }

        $perPage = (int) $request->get('per_page', 20);
        $payments = $query->paginate($perPage);
        $payments->getCollection()->transform(function ($payment) {
            $payment->invoice_url = $payment->order_id
                ? url('/sales/orders/' . $payment->order_id . '/invoice')
                : null;
            $payment->order_number = $payment->order?->order_number ?? null;
            return $payment;
        });

        $typeTotalsRaw = Payment::select('payment_type', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_type')
            ->get()
            ->keyBy(fn ($row) => strtolower($row->payment_type ?? ''));

        $statusTotalsRaw = Payment::select('status', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy(fn ($row) => strtolower($row->status ?? ''));

        $milesAvailable = (float) (UserMiles::sum('available_miles') ?? 0);
        $milesRate = (float) (Setting::get('miles_to_currency_rate', 1) ?? 1);

        $summary = [
            'vendor_payouts' => (float) ($typeTotalsRaw->get('vendor_share')->total ?? 0),
            'cashback_total' => (float) ($typeTotalsRaw->get('cashback')->total ?? 0),
            'commission_total' => (float) ($typeTotalsRaw->get('commission')->total ?? 0),
            'order_volume' => (float) ($typeTotalsRaw->get('order')->total ?? 0),
            'pending_amount' => (float) ($statusTotalsRaw->get('pending')->total ?? 0),
            'completed_amount' => (float) ($statusTotalsRaw->get('completed')->total ?? 0),
            'failed_amount' => (float) ($statusTotalsRaw->get('failed')->total ?? 0),
        ];

        return response()->json([
            'payments' => $payments,
            'summary' => $summary,
            'miles' => [
                'available' => $milesAvailable,
                'cash_value' => $milesAvailable * $milesRate,
                'rate' => $milesRate,
            ],
            'type_breakdown' => $typeTotalsRaw,
            'status_breakdown' => $statusTotalsRaw,
        ]);
    }

    public function showPayment(Payment $payment)
    {
        $payment->load([
            'user:id,name,email,phone',
            'vendor:id,business_name,email,phone',
            'partner:id,company_name,email,phone',
            'order:id,order_number,total_amount,vendor_amount,commission_amount,toonga_amount,commission_rate,reward_type,reward_amount,cashback_amount,status,payment_status,created_at',
            'transactions' => function ($query) {
                $query->select('id', 'payment_id', 'transaction_type', 'amount', 'currency', 'status', 'reference_number', 'description', 'created_at')
                    ->orderByDesc('created_at');
            },
            'statusLogs' => function ($query) {
                $query->select('id', 'payment_id', 'from_status', 'to_status', 'context', 'message', 'metadata', 'created_at')
                    ->orderByDesc('created_at');
            },
        ]);

        $this->hydratePaymentFinancials($payment);
        $payment->related_payments = $this->resolveRelatedPayments($payment);

        return response()->json([
            'payment' => $payment,
        ]);
    }

    public function contractsSigned(Request $request)
    {
        $contracts = VendorContract::with('vendor')
            ->whereIn('status', ['signed','uploaded','approved'])
            ->orderByDesc('contract_signed_at')
            ->paginate((int)$request->get('per_page', 20));
        return response()->json(['contracts' => $contracts]);
    }

    public function categories()
    {
        $categories = Category::orderBy('name')->get(['id','name','default_commission_rate']);
        return response()->json(['categories' => $categories]);
    }

    public function subcategories(Request $request)
    {
        $query = Subcategory::query()->orderBy('name');
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        $subs = $query->get(['id','name','category_id']);
        return response()->json(['subcategories' => $subs]);
    }

    public function attributes(Request $request)
    {
        try {
            $query = CategoryAttribute::with(['subcategory:id,name', 'category:id,name'])->orderBy('id');
            if (Schema::hasColumn('category_attributes', 'display_order')) {
                $query->orderBy('display_order');
            }
            if ($request->filled('subcategory_id')) {
                $subcat = Subcategory::find($request->input('subcategory_id'));
                if ($subcat) {
                    $query->where(function ($q) use ($subcat) {
                        $q->where('subcategory_id', $subcat->id)
                          ->orWhere(function ($q2) use ($subcat) {
                              $q2->whereNull('subcategory_id')->where('category_id', $subcat->category_id);
                          });
                    });
                } elseif ($request->filled('category_id')) {
                    $query->where('category_id', $request->input('category_id'));
                } else {
                    $query->whereRaw('0=1');
                }
            } elseif ($request->filled('category_id')) {
                $query->where('category_id', $request->input('category_id'));
            } else {
                $query->limit(0);
            }

            $attrs = $query->get()->map(function ($attr) {
                $options = $attr->options;
                if (is_string($options) && $options !== '') {
                    $decoded = json_decode($options, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $options = $decoded;
                    }
                }
                if (is_array($options)) {
                    $options = array_map(function ($option) {
                        if (is_array($option)) {
                            return [
                                'id' => $option['id'] ?? $option['value'] ?? $option['label'] ?? null,
                                'label' => $option['label'] ?? $option['value'] ?? $option['id'] ?? '',
                                'value' => $option['value'] ?? $option['id'] ?? $option['label'] ?? '',
                            ];
                        }
                        return [
                            'id' => $option,
                            'label' => $option,
                            'value' => $option,
                        ];
                    }, $options);
                } else {
                    $options = [];
                }

                return [
                    'id' => $attr->id,
                    'name' => $attr->name,
                    'input_type' => $attr->input_type ?? $attr->type ?? 'text',
                    'is_required' => (bool) $attr->is_required,
                    'subcategory_name' => optional($attr->subcategory)->name,
                    'options' => $options,
                ];
            })->values();

            return response()->json(['attributes' => $attrs]);
        } catch (\Throwable $e) {
            \Log::error('sales.attributes.fetch_failed', ['error' => $e->getMessage()]);
            return response()->json(['attributes' => []], 200);
        }
    }

    public function vendorsSimple()
    {
        $query = Vendor::with([
                'categories:id,name',
                'contracts' => function ($q) {
                    $q->orderByDesc('contract_signed_at')
                      ->orderByDesc('contract_uploaded_at')
                      ->orderByDesc('contract_approved_at')
                      ->orderByDesc('id')
                      ->limit(1);
                },
            ])
            ->where('status', 'approved')
            ->whereHas('contracts', function ($q) {
                $q->where('status', 'approved');
            })
            ->orderBy('business_name');
        if (request()->filled('search')) {
            $term = trim((string) request()->input('search'));
            $query->where('business_name', 'like', "%{$term}%");
        }
        if (request()->filled('limit')) {
            $query->limit((int) request()->input('limit'));
        }
        $vendors = $query->get(['id','business_name','status']);
        $vendors->transform(function ($vendor) {
            $vendor->category_ids = $vendor->categories?->pluck('id')->all() ?? [];
            $vendor->unsetRelation('categories');
            $latestContract = $vendor->contracts->first();
            $vendor->contract_status = $latestContract->status ?? null;
            $vendor->unsetRelation('contracts');
            return $vendor;
        });
        return response()->json(['vendors' => $vendors]);
    }

    public function offers(Request $request)
    {
        $query = PartnerOffer::with('partner');

        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhereHas('partner', function ($partner) use ($term) {
                        $partner->where('company_name', 'like', "%{$term}%");
                    });
            });
        }

        $offers = $query->orderByDesc('created_at')
            ->paginate((int) $request->get('per_page', 20));

        return response()->json(['offers' => $offers]);
    }

    public function reels(Request $request)
    {
        $query = Reel::with(['vendor', 'vendorProfile', 'product.vendor', 'offer'])
            ->orderByDesc('created_at');

        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhereHas('product', function ($p) use ($term) {
                        $p->where('name', 'like', "%{$term}%");
                    })
                    ->orWhereHas('vendorProfile', function ($vp) use ($term) {
                        $vp->where('business_name', 'like', "%{$term}%");
                    });
            });
        }

        $reels = $query->paginate((int) $request->get('per_page', 20));

        return response()->json($reels);
    }

    public function storeReel(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'vendor_id' => 'required|exists:vendors,id',
            'product_id' => 'nullable|exists:products,id',
            'video_url' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm,video/ogg,video/mpeg,video/x-m4v|max:204800',
            'duration' => 'nullable|string|max:50',
        ]);

        $vendor = Vendor::findOrFail($validated['vendor_id']);
        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'linked_product_id' => $validated['product_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'vendor_id' => $vendor->user_id,
            'status' => 'pending',
            'is_active' => false,
        ];

        if ($request->hasFile('video_file')) {
            $upload = $this->handleUploadedFile($request->file('video_file'));
            if ($upload) {
                $payload['video_type'] = 'local';
                $payload['video_url'] = $upload['path'];
            }
        } elseif (!empty($validated['video_url'])) {
            $preview = $this->detectVideoType($validated['video_url']);
            $payload['video_type'] = $preview['type'] ?? $this->inferVideoType($validated['video_url']);
            $payload['video_url'] = $preview['embed'] ?? $validated['video_url'];
            if (!empty($preview['thumbnail'])) {
                $payload['thumbnail'] = $preview['thumbnail'];
            }
        } else {
            return response()->json(['errors' => ['video_url' => ['Provide a video URL or upload a file.']]], 422);
        }

        $reel = Reel::create($payload);

        return response()->json([
            'message' => 'Reel submitted for moderation.',
            'reel' => $reel->load(['vendor', 'vendorProfile', 'product.vendor', 'offer']),
        ], 201);
    }

    protected function handleUploadedFile($file): ?array
    {
        if (!$file) {
            return null;
        }

        $path = $file->store('reels/uploads', 'public');
        return [
            'path' => $path,
            'preview' => Storage::disk('public')->url($path),
        ];
    }

    public function notifications()
    {
        $window = now()->subDay();

        $vendorQuery = Vendor::query()->where('updated_at', '>=', $window);
        if (Schema::hasColumn('vendors', 'status')) {
            $vendorQuery->where('status', 'approved');
        }
        $vendorApprovals = $vendorQuery->count();

        $productQuery = Product::query()->where('updated_at', '>=', $window);
        if (Schema::hasColumn('products', 'approval_status')) {
            $productQuery->where('approval_status', 'approved');
        } elseif (Schema::hasColumn('products', 'status')) {
            $productQuery->where('status', 'approved');
        }
        $productApprovals = $productQuery->count();

        $reelQuery = Reel::query()->where('updated_at', '>=', $window);
        if (Schema::hasColumn('reels', 'status')) {
            $reelQuery->where('status', 'approved');
        } elseif (Schema::hasColumn('reels', 'is_published')) {
            $reelQuery->where('is_published', true);
        }
        $reelApprovals = $reelQuery->count();

        $newTickets = SalesTicket::query()
            ->where('created_at', '>=', $window)
            ->whereIn('status', ['open', 'new', 'pending'])
            ->count();

        $total = $vendorApprovals + $productApprovals + $reelApprovals + $newTickets;

        return response()->json([
            'window_hours' => 24,
            'vendor_approved' => $vendorApprovals,
            'product_approved' => $productApprovals,
            'reel_approved' => $reelApprovals,
            'new_tickets' => $newTickets,
            'total' => $total,
        ]);
    }

    protected function detectVideoType(string $url): array
    {
        $result = ['type' => null, 'thumbnail' => null, 'embed' => null];

        if (preg_match('/(?:youtube\.com\/watch\?v=|youtube\.com\/embed\/|youtu\.be\/)([A-Za-z0-9_-]+)/', $url, $m)) {
            $id = $m[1];
            $result['type'] = 'youtube';
            $result['embed'] = "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1";
            $result['thumbnail'] = "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
            return $result;
        }

        if (preg_match('#tiktok\.com/(@[A-Za-z0-9._-]+/video/([0-9]+))#', $url, $m) || preg_match('#tiktok\.com\/video\/([0-9]+)#', $url, $m)) {
            $id = $m[2] ?? $m[1] ?? null;
            if ($id) {
                $result['type'] = 'tiktok';
                $result['embed'] = "https://www.tiktok.com/embed/v2/{$id}";
                return $result;
            }
            $result['type'] = 'tiktok';
            $result['embed'] = $url;
            return $result;
        }

        if (Str::contains($url, 'drive.google.com')) {
            $result['type'] = 'gdrive';
            $base = $url;
            if (preg_match('#/d/([a-zA-Z0-9_-]+)#', $url, $m) || preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $url, $m)) {
                $fid = $m[1];
                $base = "https://drive.google.com/file/d/{$fid}/preview";
            } elseif (str_contains($url, '/view')) {
                $base = str_replace('/view', '/preview', $url);
            } elseif (!str_contains($url, '/preview')) {
                $base = rtrim($url, '/') . '/preview';
            }

            $parts = parse_url($base);
            $query = [];
            if (!empty($parts['query'])) {
                parse_str($parts['query'], $query);
            }
            $query['autoplay'] = '1';
            $query['mute'] = '1';
            $query['controls'] = '0';
            $query['loop'] = '1';

            $rebuilt = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? 'drive.google.com');
            if (!empty($parts['port'])) {
                $rebuilt .= ':' . $parts['port'];
            }
            $rebuilt .= $parts['path'] ?? '';
            $rebuilt .= '?' . http_build_query($query);
            if (!empty($parts['fragment'])) {
                $rebuilt .= '#' . $parts['fragment'];
            }

            $result['embed'] = $rebuilt;
            return $result;
        }

        if ($this->isDirectVideoFile($url)) {
            $result['type'] = 'local';
            return $result;
        }

        if (preg_match('/^https?:\/\//', $url)) {
            $result['type'] = 'link';
            $result['embed'] = $url;
        }

        return $result;
    }

    protected function isDirectVideoFile(?string $url): bool
    {
        if (!$url) {
            return false;
        }

        return (bool) preg_match('/\.(?:mp4|m4v|mov|webm|ogg|ogv|mkv)(?:[\\?#].*)?$/i', $url);
    }

    public function previewReel(Request $request)
    {
        $request->validate([
            'video_url' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm,video/ogg,video/mpeg,video/x-m4v|max:204800',
        ]);

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $tmpPath = $file->store('temp_reels', 'public');
            return response()->json([
                'type' => 'local',
                'preview' => Storage::disk('public')->url($tmpPath),
                'tmp_path' => $tmpPath,
            ]);
        }

        $url = $request->input('video_url');
        if (!$url) {
            return response()->json(['type' => null]);
        }

        return response()->json($this->detectVideoType($url));
    }

    public function updateReel(Request $request, $id)
    {
        $reel = Reel::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'vendor_id' => 'nullable|exists:vendors,id',
            'product_id' => 'nullable|exists:products,id',
            'video_url' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm,video/ogg,video/mpeg,video/x-m4v|max:204800',
            'duration' => 'nullable|string|max:50',
        ]);

        $payload = [
            'title' => $validated['title'] ?? $reel->title,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $reel->description,
            'duration' => $validated['duration'] ?? $reel->duration,
        ];

        if ($request->filled('vendor_id')) {
            $vendor = Vendor::findOrFail($validated['vendor_id']);
            $payload['vendor_id'] = $vendor->user_id;
        }

        if ($request->filled('product_id')) {
            $payload['linked_product_id'] = $validated['product_id'];
        } elseif ($request->has('product_id')) {
            $payload['linked_product_id'] = null;
        }

        if ($request->hasFile('video_file')) {
            $upload = $this->handleUploadedFile($request->file('video_file'));
            if ($upload) {
                $payload['video_type'] = 'local';
                $payload['video_url'] = $upload['path'];
            }
        } elseif ($request->filled('video_url')) {
            if ($validated['video_url'] !== $reel->video_url) {
                $preview = $this->detectVideoType($validated['video_url']);
                $payload['video_type'] = $preview['type'] ?? $this->inferVideoType($validated['video_url']);
                $payload['video_url'] = $preview['embed'] ?? $validated['video_url'];
                if (!empty($preview['thumbnail'])) {
                    $payload['thumbnail'] = $preview['thumbnail'];
                }
            }
        }

        $reel->fill($payload);
        $reel->status = $reel->status === 'approved' ? 'approved' : 'pending';
        $reel->save();

        return response()->json([
            'message' => 'Reel updated.',
            'reel' => $reel->fresh()->load(['vendor', 'vendorProfile', 'product.vendor', 'offer']),
        ]);
    }

    public function deleteReel($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->delete();
        return response()->json(['deleted' => true]);
    }

    protected function inferVideoType(?string $url): string
    {
        if (!$url) {
            return 'link';
        }

        $lower = strtolower($url);
        if (str_contains($lower, 'youtube.com') || str_contains($lower, 'youtu.be')) {
            return 'youtube';
        }

        if (str_contains($lower, 'drive.google.com')) {
            return 'gdrive';
        }

        if (str_contains($lower, 'tiktok.com')) {
            return 'tiktok';
        }

        if ($this->isDirectVideoFile($url)) {
            return 'local';
        }

        return 'link';
    }

    protected function syncProductAttributes(Product $product, $attributeValues): void
    {
        $values = $this->normalizeAttributeValues($attributeValues);

        DB::transaction(function () use ($product, $values) {
            ProductAttributeValue::where('product_id', $product->id)->delete();
            if (empty($values)) {
                return;
            }

            $pavColumns = Schema::hasTable('product_attribute_values')
                ? Schema::getColumnListing('product_attribute_values')
                : [];
            $hasValueJson = in_array('value_json', $pavColumns);

            foreach ($values as $attrId => $value) {
                $attribute = CategoryAttribute::find($attrId);
                if (!$attribute) {
                    continue;
                }

                if (is_array($value)) {
                    $allNumeric = collect($value)->every(fn ($v) => is_numeric($v));
                    if ($allNumeric) {
                        foreach ($value as $optionId) {
                            $option = AttributeOption::find($optionId);
                            if ($option) {
                                ProductAttributeValue::create([
                                    'product_id' => $product->id,
                                    'attribute_id' => $attrId,
                                    'attribute_option_id' => $option->id,
                                    'value' => $option->value ?? $option->label ?? null,
                                ]);
                            }
                        }
                        continue;
                    }

                    if ($hasValueJson) {
                        ProductAttributeValue::create([
                            'product_id' => $product->id,
                            'attribute_id' => $attrId,
                            'value_json' => $value,
                        ]);
                    }
                    continue;
                }

                if (is_numeric($value)) {
                    $option = AttributeOption::find($value);
                    if ($option) {
                        ProductAttributeValue::create([
                            'product_id' => $product->id,
                            'attribute_id' => $attrId,
                            'attribute_option_id' => $option->id,
                            'value' => $option->value ?? $option->label ?? null,
                        ]);
                        continue;
                    }
                }

                ProductAttributeValue::create([
                    'product_id' => $product->id,
                    'attribute_id' => $attrId,
                    'value' => is_scalar($value) ? (string) $value : null,
                    'value_json' => $hasValueJson && !is_scalar($value) ? $value : null,
                ]);
            }
        });
    }

    protected function normalizePaymentMetadata($metadata): array
    {
        if (is_array($metadata)) {
            return $metadata;
        }

        if (is_string($metadata) && $metadata !== '') {
            $decoded = json_decode($metadata, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    protected function resolveRelatedPayments(Payment $payment): array
    {
        $metadata = $this->normalizePaymentMetadata($payment->metadata);
        $orderId = $payment->order_id;
        $sourcePayment = null;

        if (!$orderId && isset($metadata['source_payment_id'])) {
            $sourcePayment = Payment::find($metadata['source_payment_id']);
            if ($sourcePayment) {
                $orderId = $sourcePayment->order_id ?: $orderId;
            }
        }

        $query = Payment::query()
            ->with([
                'order:id,order_number,total_amount,vendor_amount,commission_amount,toonga_amount,commission_rate,reward_type,reward_amount,cashback_amount',
            ])
            ->select('id', 'payment_type', 'reference_number', 'amount', 'currency', 'status', 'order_id', 'metadata', 'created_at', 'completed_at');

        if ($orderId) {
            $query->where('order_id', $orderId);
        } else {
            $ids = array_filter([$payment->id, $sourcePayment?->id]);
            if (empty($ids)) {
                $ids = [$payment->id];
            }
            $query->whereIn('id', $ids);
        }

        $related = $query->orderBy('created_at')->get();

        if ($related->isEmpty()) {
            $related = collect([$payment]);
        }

        return $related->map(function (Payment $item) {
            $this->hydratePaymentFinancials($item);
            return [
                'id' => $item->id,
                'payment_type' => $item->payment_type,
                'reference_number' => $item->reference_number,
                'amount' => (float) ($item->amount ?? 0),
                'currency' => $item->currency,
                'status' => $item->status,
                'order_id' => $item->order_id,
                'metadata' => $item->metadata,
                'created_at' => $item->created_at,
                'completed_at' => $item->completed_at,
            ];
        })->keyBy('payment_type')->toArray();
    }

    protected function hydratePaymentFinancials(Payment $payment): Payment
    {
        $metadata = $this->normalizePaymentMetadata($payment->metadata);
        $order = $payment->relationLoaded('order') ? $payment->order : null;

        if ($order) {
            $metadata['order_number'] ??= $order->order_number;
            $metadata['order_total'] ??= (float) ($order->total_amount ?? 0);
            if ($order->vendor_amount !== null && !array_key_exists('vendor_amount', $metadata)) {
                $metadata['vendor_amount'] = (float) $order->vendor_amount;
            }
            if ($order->commission_amount !== null && !array_key_exists('commission_amount', $metadata)) {
                $metadata['commission_amount'] = (float) $order->commission_amount;
            }
            if ($order->toonga_amount !== null && !array_key_exists('toonga_amount_net', $metadata)) {
                $metadata['toonga_amount_net'] = (float) $order->toonga_amount;
            }
            if ($order->commission_rate !== null && !array_key_exists('commission_rate', $metadata)) {
                $metadata['commission_rate'] = ((float) $order->commission_rate) / 100;
            }
            if ($order->cashback_amount !== null && !array_key_exists('cashback_amount', $metadata)) {
                $metadata['cashback_amount'] = (float) $order->cashback_amount;
            }

            if ($order->reward_type === 'miles') {
                $metadata['reward_type'] = 'miles';
                $metadata['reward_miles'] ??= (int) $order->reward_amount;
                $rate = (float) (Setting::get('miles_to_currency_rate', 1) ?? 1);
                if (!array_key_exists('miles_value', $metadata) && ($metadata['reward_miles'] ?? null)) {
                    $metadata['miles_value'] = round($metadata['reward_miles'] * $rate, 2);
                }
            } elseif ($order->reward_type === 'cashback') {
                $metadata['reward_type'] = 'cashback';
                if (!array_key_exists('cashback_amount', $metadata)) {
                    $metadata['cashback_amount'] = (float) $order->reward_amount;
                }
            }
        }

        if ($payment->payment_type === Payment::TYPE_VENDOR_SHARE && !array_key_exists('vendor_amount', $metadata)) {
            $metadata['vendor_amount'] = (float) ($payment->amount ?? 0);
        }

        if ($payment->payment_type === Payment::TYPE_COMMISSION && !array_key_exists('toonga_amount_net', $metadata)) {
            $metadata['toonga_amount_net'] = (float) ($payment->amount ?? 0);
        }

        if ($payment->payment_type === Payment::TYPE_CASHBACK) {
            $metadata['cashback_amount'] ??= (float) ($payment->amount ?? 0);
            if (empty($metadata['cashback_breakdown'])) {
                $metadata['cashback_breakdown'] = [[
                    'recipient' => $payment->recipient_name,
                    'type' => 'cashback',
                    'cashback_amount' => (float) ($payment->amount ?? 0),
                ]];
            }
        }

        if (!array_key_exists('miles_status', $metadata) && ($metadata['reward_type'] ?? null) === 'miles') {
            $metadata['miles_status'] = $payment->status;
        }

        $payment->metadata = $metadata;

        return $payment;
    }

    protected function normalizeAttributeValues($attributeValues): array
    {
        if (is_string($attributeValues)) {
            $decoded = json_decode($attributeValues, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            return [];
        }

        return is_array($attributeValues) ? $attributeValues : [];
    }

    protected function buildAttributeValuePayload(Product $product): array
    {
        $product->loadMissing('attributeValues');
        $result = [];

        foreach ($product->attributeValues as $value) {
            $attrId = (string) $value->attribute_id;

            if ($value->attribute_option_id) {
                if (!isset($result[$attrId]) || !is_array($result[$attrId])) {
                    $result[$attrId] = [];
                }

                $optionId = (int) $value->attribute_option_id;
                if (!in_array($optionId, $result[$attrId], true)) {
                    $result[$attrId][] = $optionId;
                }
                continue;
            }

            if (!empty($value->value_json)) {
                $result[$attrId] = $value->value_json;
                continue;
            }

            if ($value->value !== null && $value->value !== '') {
                $result[$attrId] = $value->value;
            }
        }

        return $result;
    }

    protected function extractProductImageList(Product $product): array
    {
        $images = $product->images;
        $list = [];

        if (is_string($images) && $images !== '') {
            $decoded = json_decode($images, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $images = $decoded;
            }
        }

        if (is_array($images)) {
            foreach ($images as $image) {
                $value = null;
                if (is_string($image)) {
                    $value = trim($image);
                } elseif (is_array($image)) {
                    $value = $image['url'] ?? $image['path'] ?? null;
                }
                if ($value && trim($value) !== '') {
                    $list[] = $value;
                }
            }
        }

        if (empty($list) && !empty($product->featured_image)) {
            $list[] = $product->featured_image;
        }

        return array_values(array_unique($list));
    }

    protected function markProductAsPending(Product $product): void
    {
        $updates = [];
        try {
            $columns = Schema::getColumnListing('products');
        } catch (\Throwable $e) {
            $columns = [];
        }

        if (in_array('status', $columns)) {
            $updates['status'] = 'pending';
        }
        if (in_array('approval_status', $columns)) {
            $updates['approval_status'] = 'pending';
        }
        if (in_array('product_status', $columns)) {
            // Legacy schemas expect only active/inactive values.
            $updates['product_status'] = 'inactive';
        }
        if (in_array('approved_at', $columns)) {
            $updates['approved_at'] = null;
        }
        if (in_array('approved_by', $columns)) {
            $updates['approved_by'] = null;
        }

        if (!empty($updates)) {
            $product->forceFill($updates);
            if ($product->isDirty()) {
                $product->save();
            }
        }
    }

    protected function refreshProductReviewStats(Product $product): void
    {
        $stats = ProductReview::where('product_id', $product->id)
            ->where('status', 'approved')
            ->selectRaw('COUNT(*) as count, AVG(rating) as avg')
            ->first();

        $avg = $stats->avg ?? 0;
        $product->rating = round($avg, 2);
        $product->reviews_count = (int) ($stats->count ?? 0);
        if ($product->isDirty(['rating', 'reviews_count'])) {
            $product->save();
        }
    }

    protected function avatarUrl($user): ?string
    {
        if (!$user || !$user->avatar) {
            return null;
        }

        if (str_starts_with($user->avatar, 'http://') || str_starts_with($user->avatar, 'https://')) {
            return $user->avatar;
        }

        return Storage::disk('public')->url($user->avatar);
    }
}

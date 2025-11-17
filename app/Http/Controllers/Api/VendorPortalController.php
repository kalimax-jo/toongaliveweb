<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Subcategory;
use App\Models\CategoryAttribute;
use App\Models\Reel;
use App\Models\SalesTicket;
use App\Models\SalesTicketComment;
use App\Models\VendorFollow;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\User;
use App\Mail\DriverAssignmentMail;

class VendorPortalController extends Controller
{
    protected function currentVendor(): Vendor
    {
        $vendorId = request()->attributes->get('vendor_id');
        return Vendor::findOrFail($vendorId);
    }

    protected function vendorUserId(?Vendor $vendor = null): int
    {
        $vendor ??= $this->currentVendor();
        return (int) ($vendor->user_id ?? 0);
    }

    protected function transformOrder(Order $order): array
    {
        $customerName = $order->user ? $order->user->name : null;

        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => (float) $order->total_amount,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'created_at' => $order->created_at,
            'customer' => $customerName,
            'customer_name' => $customerName,
            'pickup_status' => $order->pickup_status,
            'picked_up_at' => $order->picked_up_at,
            'delivery_confirmed_at' => $order->delivery_confirmed_at,
            'driver_name' => $order->driver_name,
            'driver_phone' => $order->driver_phone,
            'driver_email' => $order->driver?->email,
            'delivery_qr_token' => $order->delivery_qr_token,
            'delivery_qr_url' => $order->delivery_qr_token ? url('/driver/confirm/' . $order->delivery_qr_token) : null,
        ];
    }

    public function me()
    {
        $vendor = $this->currentVendor()->load(['category', 'categories', 'contract', 'user']);
        $user = $vendor->user
            ?: (\Illuminate\Support\Facades\Auth::guard('vendor')->user()
                ?: auth()->user());

        $userPayload = null;
        if ($user) {
            $userPayload = $user->only([
                'id',
                'name',
                'email',
                'phone',
                'role',
                'is_active',
                'last_login_at',
            ]);
        }

        return response()->json([
            'vendor' => $vendor,
            'user' => $userPayload,
        ]);
    }

    public function profile()
    {
        $vendor = $this->currentVendor();
        return response()->json([
            'vendor' => $vendor->only([
                'id','business_name','contact_name','email','phone','address','description','website','logo',
                'commission_rate','reward_type','bank_details'
            ])
        ]);
    }

    public function updateProfile(Request $request)
    {
        $vendor = $this->currentVendor();

        $validated = $request->validate([
            'business_name' => 'sometimes|required|string|max:255',
            'contact_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'reward_type' => 'nullable|in:miles,cashback,none',
            'bank_details' => 'nullable', // JSON or array
            'logo' => 'nullable|image|max:4096',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('vendors/logos', 'public');
            $validated['logo'] = $path;
        }

        // Normalize bank_details
        if ($request->has('bank_details')) {
            $val = $request->input('bank_details');
            if (is_string($val)) {
                $decoded = json_decode($val, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $validated['bank_details'] = $decoded;
                }
            }
        }

        $vendor->fill($validated);
        $vendor->save();

        return response()->json(['message' => 'Profile updated', 'vendor' => $vendor->fresh()]);
    }

    public function overview()
    {
        $vendor = $this->currentVendor();
        $totalProducts = Product::where('vendor_id', $vendor->id)->count();
        $totalOrders = Order::where('vendor_id', $vendor->id)->count();
        $totalRevenue = Order::where('vendor_id', $vendor->id)->where('payment_status', 'paid')->sum('total_amount');
        // Commission could be derived from vendor.commission_rate * revenue/100
        $commissionRate = (float) ($vendor->commission_rate ?? 0);
        $totalCommission = round(($commissionRate / 100.0) * (float)$totalRevenue, 2);
        return [
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_revenue' => (float)$totalRevenue,
            'total_commission' => $totalCommission,
        ];
    }

    public function products(Request $request)
    {
        $vendor = $this->currentVendor();
        // Build a safe select list based on available columns
        $select = ['id', 'name'];
        try {
            if (\Schema::hasColumn('products', 'price')) $select[] = 'price';
            if (\Schema::hasColumn('products', 'status')) $select[] = 'status';
            if (\Schema::hasColumn('products', 'product_status')) $select[] = 'product_status';
            if (\Schema::hasColumn('products', 'approval_status')) $select[] = 'approval_status';
            if (\Schema::hasColumn('products', 'featured_image')) $select[] = 'featured_image';
            if (\Schema::hasColumn('products', 'sku')) $select[] = 'sku';
            if (\Schema::hasColumn('products', 'quantity')) $select[] = 'quantity';
            if (\Schema::hasColumn('products', 'stock_quantity')) $select[] = 'stock_quantity';
            if (\Schema::hasColumn('products', 'created_at')) $select[] = 'created_at';
            if (\Schema::hasColumn('products', 'updated_at')) $select[] = 'updated_at';
        } catch (\Throwable $e) {
            // Fallback minimal selection if schema check fails in some environments
            $select = ['id','name','created_at'];
        }

        $query = Product::with(['images'])->where('vendor_id', $vendor->id);
        $query->orderByDesc('created_at');
        $products = $query->limit(50)->get($select);

        // Compute a reliable featured_image and normalize quantity
        $products->transform(function($p){
            if (empty($p->featured_image)) {
                $firstPath = data_get($p, 'images.0.path');
                if (!empty($firstPath)) { $p->featured_image = ltrim($firstPath, '/'); }
            }
            // Normalize quantity accessor if stock_quantity is present
            if (!isset($p->quantity) && isset($p->stock_quantity)) {
                $p->quantity = $p->stock_quantity;
            }
            // Do not include images array in response to keep payload small
            unset($p->images);
            return $p;
        });

        return ['products' => $products];
    }

    /**
     * Recent payments to this vendor (completed only)
     */
    public function payments(Request $request)
    {
        $vendor = $this->currentVendor();
        $query = Payment::where('vendor_id', $vendor->id)
            ->orderByDesc('completed_at')
            ->orderByDesc('created_at');

        $status = strtolower((string) $request->get('status', ''));
        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        $type = strtolower((string) $request->get('type', ''));
        if ($type !== '' && $type !== 'all') {
            $query->where('payment_type', $type);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $summary = [
            'total_received' => (float) Payment::where('vendor_id', $vendor->id)
                ->where('status', 'completed')
                ->sum('amount'),
            'pending_amount' => (float) Payment::where('vendor_id', $vendor->id)
                ->whereIn('status', ['pending', 'processing'])
                ->sum('amount'),
            'last_payout_at' => optional(
                Payment::where('vendor_id', $vendor->id)
                    ->where('status', 'completed')
                    ->orderByDesc('completed_at')
                    ->first()
            )?->completed_at,
        ];

        if ($request->has('per_page') || $request->has('page') || $request->boolean('paginated')) {
            $perPage = min(100, max(5, (int) $request->get('per_page', 25)));
            $payments = $query->paginate($perPage);
        } else {
            $limit = max(1, (int) $request->get('limit', 10));
            $payments = $query->limit($limit)
                ->get([
                    'id',
                    'payment_type',
                    'reference_number',
                    'amount',
                    'currency',
                    'status',
                    'payment_method',
                    'completed_at',
                    'created_at',
                    'description',
                    'metadata',
                ]);
        }

        $map = function ($payment) {
            return [
                'id' => $payment->id,
                'type' => $payment->payment_type,
                'reference' => $payment->reference_number,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'status' => $payment->status,
                'method' => $payment->payment_method,
                'completed_at' => $payment->completed_at,
                'created_at' => $payment->created_at,
                'description' => $payment->description,
                'metadata' => $payment->metadata ?? null,
            ];
        };

        if ($payments instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $payments->getCollection()->transform($map);
        } else {
            $payments = $payments->map($map);
        }

        return response()->json([
            'payments' => $payments,
            'summary' => $summary,
        ]);
    }

    /**
     * Top selling products for this vendor by total quantity and revenue
     */
    public function topProducts()
    {
        $vendor = $this->currentVendor();
        return response()->json([
            'top_products' => $this->resolveTopProducts($vendor),
        ]);
    }

    /**
     * Recent orders for this vendor
     */
    public function recentOrders()
    {
        $vendor = $this->currentVendor();
        $limit = request()->get('limit', 10);
        
        $orders = Order::where('vendor_id', $vendor->id)
            ->with(['user', 'driver'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'orders' => $orders->map(fn ($order) => $this->transformOrder($order))
        ]);
    }

    /**
     * All orders for this vendor (for Orders & Sales page)
     */
    public function allOrders()
    {
        $vendor = $this->currentVendor();
        
        $orders = Order::where('vendor_id', $vendor->id)
            ->with(['user', 'driver'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'orders' => $orders->map(fn ($order) => $this->transformOrder($order))
        ]);
    }

    public function updateOrderLogistics(Request $request, Order $order)
    {
        $vendor = $this->currentVendor();

        if ((int) $order->vendor_id !== (int) $vendor->id) {
            abort(403, 'You cannot modify this order');
        }

        $validated = $request->validate([
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:50',
            'driver_email' => 'nullable|email',
            'pickup_status' => 'nullable|in:awaiting_pickup,picked_up,in_transit,delivered',
            'mark_picked_up' => 'nullable|boolean',
            'mark_delivered' => 'nullable|boolean',
        ]);

        $driverUser = null;
        $driverJustAssigned = false;

        if (array_key_exists('driver_email', $validated)) {
            $email = $validated['driver_email'];
            if ($email) {
                $driverUser = User::where('email', $email)->where('role', 'driver')->first();
                if (!$driverUser) {
                    return response()->json([
                        'message' => 'Driver account not found for the provided email.',
                        'errors' => ['driver_email' => ['Driver account not found']],
                    ], 422);
                }

                if ((int) ($order->driver_id ?? 0) !== (int) $driverUser->id) {
                    $driverJustAssigned = true;
                }

                $order->driver_id = $driverUser->id;

                if (!$order->delivery_qr_token) {
                    $order->delivery_qr_token = (string) Str::uuid();
                }

                if (empty($validated['driver_name']) && !$request->filled('driver_name')) {
                    $order->driver_name = $driverUser->name;
                }

                if (empty($validated['driver_phone']) && !$request->filled('driver_phone') && $driverUser->phone) {
                    $order->driver_phone = $driverUser->phone;
                }
            } else {
                $order->driver_id = null;
                $order->delivery_qr_token = null;
            }
        }

        if (array_key_exists('driver_name', $validated)) {
            $order->driver_name = $validated['driver_name'];
        }

        if (array_key_exists('driver_phone', $validated)) {
            $order->driver_phone = $validated['driver_phone'];
        }

        if (!empty($validated['mark_picked_up'])) {
            $order->pickup_status = 'picked_up';
            $order->picked_up_at = now();
            if (in_array($order->status, ['pending', 'confirmed'])) {
                $order->status = 'processing';
            }
        } elseif (!empty($validated['pickup_status'])) {
            $order->pickup_status = $validated['pickup_status'];
            if ($validated['pickup_status'] === 'picked_up' && !$order->picked_up_at) {
                $order->picked_up_at = now();
            }
        }

        if (!empty($validated['mark_delivered'])) {
            $order->pickup_status = 'delivered';
            $order->delivery_confirmed_at = now();
            $order->delivered_at = $order->delivered_at ?? now();
            $order->status = 'delivered';
        }

        $order->save();

        if ($driverJustAssigned && $driverUser) {
            Mail::to($driverUser->email)->send(new DriverAssignmentMail($order->fresh(['vendor']), $driverUser));
        }

        $fresh = $order->fresh(['user', 'driver']);

        return response()->json([
            'message' => 'Order logistics updated',
            'order' => $this->transformOrder($fresh)
        ]);
    }

    /**
     * Return subcategories limited to categories assigned to the current vendor.
     */
    public function subcategories(Request $request)
    {
        $vendor = $this->currentVendor()->load(['categories']);
        $allowedCategoryIds = collect($vendor->categories)->pluck('id')->all();
        if ($vendor->category_id) {
            $allowedCategoryIds[] = (int) $vendor->category_id;
        }
        $allowedCategoryIds = array_values(array_unique(array_map('intval', $allowedCategoryIds)));

        $query = Subcategory::with('category')->orderBy('id');

        if ($request->has('category_id') && $request->category_id !== '') {
            $catId = (int) $request->category_id;
            if (!in_array($catId, $allowedCategoryIds, true)) {
                return response()->json(['subcategories' => []]);
            }
            $query->where('category_id', $catId);
        } else {
            if (count($allowedCategoryIds)) {
                $query->whereIn('category_id', $allowedCategoryIds);
            } else {
                // No allowed categories
                return response()->json(['subcategories' => []]);
            }
        }

        $subcats = $query->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'category_id' => $s->category_id,
                'category_name' => $s->category?->name ?? null,
                'name' => $s->name,
                'slug' => $s->slug,
                'description' => $s->description,
                'created_at' => $s->created_at,
                'updated_at' => $s->updated_at,
            ];
        });

        return response()->json(['subcategories' => $subcats]);
    }

    /**
     * Return attributes for a given subcategory or category, limited to vendor's allowed categories.
     */
    public function attributes(Request $request)
    {
        $vendor = $this->currentVendor()->load(['categories']);
        $allowedCategoryIds = collect($vendor->categories)->pluck('id')->all();
        if ($vendor->category_id) { $allowedCategoryIds[] = (int) $vendor->category_id; }
        $allowedCategoryIds = array_values(array_unique(array_map('intval', $allowedCategoryIds)));

        $query = CategoryAttribute::with(['subcategory', 'category'])->orderBy('id');

        if ($request->has('subcategory_id') && $request->subcategory_id !== '') {
            $subcatId = (int) $request->subcategory_id;
            $subcat = Subcategory::find($subcatId);
            if (!$subcat || !in_array((int)$subcat->category_id, $allowedCategoryIds, true)) {
                return response()->json(['attributes' => []]);
            }
            $query->where(function($q) use ($subcat) {
                $q->where('subcategory_id', $subcat->id)
                  ->orWhere(function($q2) use ($subcat) {
                      $q2->whereNull('subcategory_id')
                         ->where('category_id', $subcat->category_id);
                  });
            });
        } elseif ($request->has('category_id') && $request->category_id !== '') {
            $catId = (int) $request->category_id;
            if (!in_array($catId, $allowedCategoryIds, true)) {
                return response()->json(['attributes' => []]);
            }
            $query->where('category_id', $catId);
        } else {
            // No context; restrict to allowed categories overall
            if (count($allowedCategoryIds)) {
                $query->whereIn('category_id', $allowedCategoryIds);
            } else {
                return response()->json(['attributes' => []]);
            }
        }

        $attrs = $query->get()->map(function ($a) {
            $opts = $a->options;
            if (is_string($opts) && $opts !== '') {
                $decoded = json_decode($opts, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $opts = $decoded;
                } else {
                    $opts = [];
                }
            }
            $normalized = [];
            if (is_array($opts)) {
                foreach ($opts as $o) {
                    if (is_string($o)) {
                        $normalized[] = ['label' => $o, 'value' => $o];
                    } elseif (is_array($o)) {
                        $normalized[] = [
                            'label' => $o['label'] ?? ($o['value'] ?? ''),
                            'value' => $o['id'] ?? ($o['value'] ?? ($o['label'] ?? ''))
                        ];
                    } elseif (is_object($o)) {
                        $normalized[] = [
                            'label' => $o->label ?? ($o->value ?? ''),
                            'value' => ($o->id ?? ($o->value ?? ($o->label ?? '')))
                        ];
                    }
                }
            }

            return [
                'id' => $a->id,
                'name' => $a->name,
                'slug' => $a->slug,
                'type' => $a->input_type,
                'unit' => null,
                'is_filterable' => (bool) $a->is_filterable,
                'is_required' => (bool) $a->is_required,
                'metadata' => null,
                'subcategory_id' => $a->subcategory_id,
                'category_id' => $a->category_id,
                'options' => $normalized,
                'created_at' => $a->created_at,
                'updated_at' => $a->updated_at,
            ];
        });

        return response()->json(['attributes' => $attrs]);
    }

    public function analytics()
    {
        $vendor = $this->currentVendor();
        $vendorId = $vendor->id;
        $vendorUserId = $this->vendorUserId($vendor);
        $start = now()->subMonths(6)->startOfMonth();

        $salesTrend = Order::where('vendor_id', $vendorId)
            ->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month")
            ->selectRaw('SUM(total_amount) as revenue')
            ->selectRaw('COUNT(*) as orders')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($row) {
                return [
                    'month' => $row->month,
                    'revenue' => (float) $row->revenue,
                    'orders' => (int) $row->orders,
                ];
            });

        $statusBreakdown = Order::where('vendor_id', $vendorId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(function ($row) {
                return [
                    'status' => $row->status ?? 'unknown',
                    'total' => (int) $row->total,
                ];
            });

        $topCustomers = Order::with('user:id,name,email')
            ->where('vendor_id', $vendorId)
            ->whereNotNull('user_id')
            ->select('user_id', DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(total_amount) as spend'))
            ->groupBy('user_id')
            ->orderByDesc('spend')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                return [
                    'user_id' => $row->user_id,
                    'name' => $row->user?->name,
                    'email' => $row->user?->email,
                    'orders' => (int) $row->orders_count,
                    'spend' => (float) $row->spend,
                ];
            });

        $reelSummary = Reel::where('vendor_id', $vendorUserId)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(views_count),0) as views')
            ->selectRaw('COALESCE(SUM(likes_count),0) as likes')
            ->selectRaw('COALESCE(SUM(comments_count),0) as comments')
            ->selectRaw('COALESCE(SUM(saves_count),0) as saves')
            ->first();
        $followerCount = VendorFollow::where('vendor_id', $vendorUserId)->count();

        $paidOrders = Order::where('vendor_id', $vendorId)
            ->where('payment_status', 'paid');
        $totalRevenue = (clone $paidOrders)->sum('total_amount');
        $averageOrder = (clone $paidOrders)->avg('total_amount') ?? 0;

        return response()->json([
            'sales_trend' => $salesTrend,
            'status_breakdown' => $statusBreakdown,
            'top_products' => $this->resolveTopProducts($vendor, 5),
            'top_customers' => $topCustomers,
            'payment_summary' => [
                'total_revenue' => (float) $totalRevenue,
                'avg_order_value' => round((float) $averageOrder, 2),
                'total_orders' => (int) Order::where('vendor_id', $vendorId)->count(),
            ],
            'reel_summary' => [
                'total_reels' => (int) ($reelSummary->total ?? 0),
                'views' => (int) ($reelSummary->views ?? 0),
                'likes' => (int) ($reelSummary->likes ?? 0),
                'comments' => (int) ($reelSummary->comments ?? 0),
                'saves' => (int) ($reelSummary->saves ?? 0),
                'followers' => (int) $followerCount,
            ],
        ]);
    }

    public function reelInsights(Request $request)
    {
        $vendor = $this->currentVendor();
        $vendorUserId = $this->vendorUserId($vendor);
        $perPage = min(50, max(5, (int) $request->get('per_page', 15)));
        $search = trim((string) $request->get('search', ''));

        $viewsSub = DB::table('reel_views')
            ->select('reel_id', DB::raw('COUNT(*) as total_views'), DB::raw('SUM(watched_seconds) as watch_time'))
            ->groupBy('reel_id');

        $likesSub = DB::table('reel_likes')
            ->select('reel_id', DB::raw('COUNT(*) as total_likes'))
            ->groupBy('reel_id');

        $commentsSub = DB::table('reel_comments')
            ->select('reel_id', DB::raw('COUNT(*) as total_comments'))
            ->groupBy('reel_id');

        $savesSub = DB::table('reel_saves')
            ->select('reel_id', DB::raw('COUNT(*) as total_saves'))
            ->groupBy('reel_id');

        $query = Reel::query()
            ->leftJoin('products', 'products.id', '=', 'reels.linked_product_id')
            ->leftJoinSub($viewsSub, 'rv', fn($join) => $join->on('rv.reel_id', '=', 'reels.id'))
            ->leftJoinSub($likesSub, 'rl', fn($join) => $join->on('rl.reel_id', '=', 'reels.id'))
            ->leftJoinSub($commentsSub, 'rc', fn($join) => $join->on('rc.reel_id', '=', 'reels.id'))
            ->leftJoinSub($savesSub, 'rs', fn($join) => $join->on('rs.reel_id', '=', 'reels.id'))
            ->where('reels.vendor_id', $vendorUserId)
            ->select([
                'reels.id',
                'reels.title',
                'reels.created_at',
                'reels.linked_product_id',
                'products.name as product_name',
                DB::raw('COALESCE(rv.total_views, reels.views_count, 0) as total_views'),
                DB::raw('COALESCE(rv.watch_time, 0) as total_watch_time'),
                DB::raw('COALESCE(rl.total_likes, reels.likes_count, 0) as total_likes'),
                DB::raw('COALESCE(rc.total_comments, reels.comments_count, 0) as total_comments'),
                DB::raw('COALESCE(rs.total_saves, reels.saves_count, 0) as total_saves'),
            ])
            ->orderByDesc('reels.created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reels.title', 'like', "%{$search}%")
                    ->orWhere('products.name', 'like', "%{$search}%");
            });
        }

        $reels = $query->paginate($perPage);

        $productIds = $reels->getCollection()
            ->pluck('linked_product_id')
            ->filter()
            ->unique()
            ->values();

        $conversions = collect();
        if ($productIds->isNotEmpty()) {
            $conversions = OrderItem::select('order_items.product_id', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.total) as revenue'))
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.vendor_id', $vendor->id)
                ->where('orders.payment_status', 'paid')
                ->whereIn('order_items.product_id', $productIds)
                ->groupBy('order_items.product_id')
                ->get()
                ->keyBy('product_id');
        }

        $reels->getCollection()->transform(function ($row) use ($conversions) {
            $views = (int) ($row->total_views ?? 0);
            $engagement = (int) ($row->total_likes + $row->total_comments + $row->total_saves);
            $conversion = $row->linked_product_id ? $conversions->get($row->linked_product_id) : null;

            $row->engagement_rate = $views > 0 ? round($engagement / $views, 4) : 0;
            $row->avg_watch_seconds = $views > 0
                ? round(((float) ($row->total_watch_time ?? 0)) / $views, 2)
                : 0;
            $row->conversions = [
                'orders' => (int) ($conversion->qty ?? 0),
                'revenue' => (float) ($conversion->revenue ?? 0),
            ];

            return $row;
        });

        $summary = Reel::where('vendor_id', $vendorUserId)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(views_count),0) as views')
            ->selectRaw('COALESCE(SUM(likes_count),0) as likes')
            ->selectRaw('COALESCE(SUM(comments_count),0) as comments')
            ->selectRaw('COALESCE(SUM(saves_count),0) as saves')
            ->first();

        $followers = VendorFollow::where('vendor_id', $vendorUserId)->count();

        return response()->json([
            'summary' => [
                'total_reels' => (int) ($summary->total ?? 0),
                'views' => (int) ($summary->views ?? 0),
                'likes' => (int) ($summary->likes ?? 0),
                'comments' => (int) ($summary->comments ?? 0),
                'saves' => (int) ($summary->saves ?? 0),
                'followers' => (int) $followers,
            ],
            'reels' => $reels,
        ]);
    }

    public function downloadReport(Request $request): StreamedResponse
    {
        $vendor = $this->currentVendor();
        $type = strtolower((string) $request->get('type', 'orders'));
        $format = strtolower((string) $request->get('format', 'csv'));
        $headers = $this->reportHeaders($type);

        if (empty($headers)) {
            abort(400, 'Unsupported report type.');
        }

        $supportedFormats = ['csv', 'xls', 'xlsx', 'pdf'];
        if (!in_array($format, $supportedFormats, true)) {
            abort(400, 'Unsupported report format.');
        }

        // Normalize excel format to xls for compatibility
        if ($format === 'xlsx') {
            $format = 'xls';
        }

        if ($format === 'csv') {
            $rows = $this->reportRows($type, $vendor);
            $filename = sprintf('toonga-%s-report-%s.csv', $type, now()->format('Ymd_His'));
            $callback = function () use ($headers, $rows) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, $headers);
                foreach ($rows as $row) {
                    fputcsv($handle, $row);
                }
                fclose($handle);
            };

            return response()->streamDownload($callback, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        }

        $rows = iterator_to_array($this->reportRows($type, $vendor));
        $title = sprintf('%s report for %s', ucfirst($type), $vendor->business_name ?? 'Vendor');
        $html = $this->renderReportTable($title, $headers, $rows);

        if ($format === 'xls') {
            $filename = sprintf('toonga-%s-report-%s.xls', $type, now()->format('Ymd_His'));
            return response()->streamDownload(function () use ($html) {
                echo $html;
            }, $filename, [
                'Content-Type' => 'application/vnd.ms-excel',
            ]);
        }

        // PDF path
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $output = $dompdf->output();
        $filename = sprintf('toonga-%s-report-%s.pdf', $type, now()->format('Ymd_His'));

        return response()->streamDownload(function () use ($output) {
            echo $output;
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function rewards()
    {
        $vendor = $this->currentVendor();
        $baseQuery = Order::where('vendor_id', $vendor->id);

        $summary = [
            'total_rewards' => (float) (clone $baseQuery)->sum(DB::raw('COALESCE(reward_amount,0)')),
            'miles_total' => (float) (clone $baseQuery)->where('reward_type', 'miles')->sum(DB::raw('COALESCE(reward_amount,0)')),
            'cashback_total' => (float) (clone $baseQuery)->where('reward_type', 'cashback')->sum(DB::raw('COALESCE(reward_amount,0)')),
            'pending_rewards' => (float) (clone $baseQuery)->whereIn('status', ['pending', 'processing'])->sum(DB::raw('COALESCE(reward_amount,0)')),
            'lifetime_orders' => (int) (clone $baseQuery)->count(),
        ];

        $breakdown = (clone $baseQuery)
            ->select('reward_type', DB::raw('COUNT(*) as count'), DB::raw('SUM(reward_amount) as total'))
            ->whereNotNull('reward_type')
            ->groupBy('reward_type')
            ->get()
            ->map(function ($row) {
                return [
                    'type' => $row->reward_type,
                    'label' => ucfirst($row->reward_type ?? 'reward'),
                    'count' => (int) $row->count,
                    'total' => (float) ($row->total ?? 0),
                ];
            })
            ->values();

        $orders = (clone $baseQuery)
            ->whereNotNull('reward_type')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['id', 'order_number', 'reward_type', 'reward_amount', 'status', 'payment_status', 'total_amount', 'commission_amount', 'created_at'])
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'reward_type' => $order->reward_type,
                    'reward_amount' => (float) ($order->reward_amount ?? 0),
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'status_label' => $this->orderStatusLabel($order->status, $order->payment_status),
                    'total_amount' => (float) ($order->total_amount ?? 0),
                    'commission_amount' => (float) ($order->commission_amount ?? 0),
                    'created_at' => $order->created_at,
                ];
            });

        return response()->json([
            'summary' => $summary,
            'breakdown' => $breakdown,
            'orders' => $orders,
        ]);
    }

    public function reviews()
    {
        $vendor = $this->currentVendor();
        $products = Product::where('vendor_id', $vendor->id)
            ->select('id', 'name', 'sku', 'price', 'rating', 'reviews_count', 'updated_at')
            ->orderByDesc('reviews_count')
            ->limit(200)
            ->get();

        $summary = [
            'total_reviews' => (int) $products->sum('reviews_count'),
            'average_rating' => $products->count() ? round((float) $products->avg('rating'), 1) : 0,
            'products_with_reviews' => (int) $products->where('reviews_count', '>', 0)->count(),
        ];

        return response()->json([
            'summary' => $summary,
            'products' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => (float) ($product->price ?? 0),
                    'rating' => (float) ($product->rating ?? 0),
                    'reviews_count' => (int) ($product->reviews_count ?? 0),
                    'updated_at' => $product->updated_at,
                ];
            }),
        ]);
    }

    public function supportTickets(Request $request)
    {
        $vendor = $this->currentVendor();
        $perPage = min(50, max(5, (int) $request->get('per_page', 10)));
        $statusFilter = strtolower((string) $request->get('status', ''));

        $query = SalesTicket::with(['comments' => function ($q) {
            $q->orderBy('created_at');
        }])
            ->where('vendor_id', $vendor->id)
            ->orderByDesc('created_at');

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $tickets = $query->paginate($perPage);
        $tickets->getCollection()->transform(function (SalesTicket $ticket) {
            return [
                'id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'subject' => $ticket->subject,
                'status' => $ticket->status,
                'status_label' => ucwords(str_replace('_', ' ', $ticket->status ?? 'open')),
                'priority' => $ticket->priority,
                'created_at' => $ticket->created_at,
                'preview' => Str::of($ticket->description ?? '')->limit(160)->value(),
                'comments' => $ticket->comments->map(function (SalesTicketComment $comment) {
                    return [
                        'id' => $comment->id,
                        'author_name' => $comment->author_name ?? 'Support',
                        'author_role' => $comment->author_role ?? 'support',
                        'body' => $comment->body,
                        'screenshot_url' => $comment->screenshot_url,
                        'created_at' => $comment->created_at,
                    ];
                }),
            ];
        });

        $summary = [
            'total' => SalesTicket::where('vendor_id', $vendor->id)->count(),
            'open' => SalesTicket::where('vendor_id', $vendor->id)->where('status', 'open')->count(),
            'in_progress' => SalesTicket::where('vendor_id', $vendor->id)->where('status', 'in_progress')->count(),
            'resolved' => SalesTicket::where('vendor_id', $vendor->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return response()->json([
            'summary' => $summary,
            'tickets' => $tickets,
        ]);
    }

    public function storeSupportTicket(Request $request)
    {
        $vendor = $this->currentVendor();
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'priority' => 'nullable|in:low,normal,urgent',
        ]);

        $ticket = SalesTicket::create([
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'] ?? 'normal',
            'status' => 'open',
            'requester_type' => 'vendor',
            'requester_id' => $vendor->id,
            'requester_name' => $vendor->contact_name ?? $vendor->business_name ?? 'Vendor',
            'requester_email' => $vendor->email,
            'vendor_id' => $vendor->id,
        ]);

        return response()->json([
            'message' => 'Ticket created.',
            'ticket' => $ticket,
        ], 201);
    }

    public function addSupportComment(Request $request, SalesTicket $ticket)
    {
        $vendor = $this->currentVendor();
        abort_unless((int) $ticket->vendor_id === (int) $vendor->id, 403, 'Unauthorized');

        $data = $request->validate([
            'body' => 'required|string|min:2',
        ]);

        $comment = $ticket->comments()->create([
            'author_name' => $vendor->contact_name ?? $vendor->business_name ?? 'Vendor',
            'author_role' => 'vendor',
            'body' => $data['body'],
        ]);

        return response()->json([
            'message' => 'Comment added.',
            'comment' => $comment,
        ]);
    }

    protected function orderStatusLabel(?string $status, ?string $paymentStatus): string
    {
        $payment = strtolower((string) $paymentStatus);
        if ($payment === 'paid') {
            return 'Paid';
        }

        $map = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'fulfilled' => 'Fulfilled',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
        ];

        $key = strtolower((string) $status);
        return $map[$key] ?? ($key ? ucwords($key) : 'Review');
    }

    protected function reportHeaders(string $type): array
    {
        return match ($type) {
            'orders' => ['Order #', 'Status', 'Payment Status', 'Total', 'Customer', 'Created'],
            'payments' => ['Reference', 'Type', 'Status', 'Amount', 'Method', 'Completed At'],
            'products' => ['Product ID', 'Name', 'Price', 'Status', 'Approval Status', 'Stock', 'Created'],
            'reels' => ['Reel ID', 'Title', 'Views', 'Likes', 'Comments', 'Linked Product', 'Created'],
            default => [],
        };
    }

    protected function reportRows(string $type, Vendor $vendor): \Generator
    {
        switch ($type) {
            case 'orders':
                foreach (Order::with('user')
                    ->where('vendor_id', $vendor->id)
                    ->orderByDesc('created_at')
                    ->cursor() as $order) {
                    yield [
                        $order->order_number,
                        $order->status,
                        $order->payment_status,
                        (float) $order->total_amount,
                        $order->user?->name,
                        optional($order->created_at)->toDateTimeString(),
                    ];
                }
                break;
            case 'payments':
                foreach (Payment::where('vendor_id', $vendor->id)
                    ->orderByDesc('completed_at')
                    ->cursor() as $payment) {
                    yield [
                        $payment->reference_number,
                        $payment->payment_type,
                        $payment->status,
                        (float) $payment->amount,
                        $payment->payment_method,
                        optional($payment->completed_at ?? $payment->created_at)->toDateTimeString(),
                    ];
                }
                break;
            case 'products':
                foreach (Product::where('vendor_id', $vendor->id)
                    ->orderByDesc('created_at')
                    ->cursor() as $product) {
                    $stock = $product->stock_quantity ?? $product->quantity ?? null;
                    yield [
                        $product->id,
                        $product->name,
                        (float) $product->price,
                        $product->status ?? $product->product_status,
                        $product->approval_status,
                        $stock,
                        optional($product->created_at)->toDateTimeString(),
                    ];
                }
                break;
            case 'reels':
                foreach (Reel::leftJoin('products', 'products.id', '=', 'reels.linked_product_id')
                    ->where('reels.vendor_id', $this->vendorUserId($vendor))
                    ->select('reels.*', 'products.name as product_name')
                    ->orderByDesc('reels.created_at')
                    ->cursor() as $reel) {
                    yield [
                        $reel->id,
                        $reel->title,
                        (int) $reel->views_count,
                        (int) $reel->likes_count,
                        (int) $reel->comments_count,
                        $reel->product_name,
                        optional($reel->created_at)->toDateTimeString(),
                    ];
                }
                break;
        }
    }

    protected function renderReportTable(string $title, array $headers, array $rows): string
    {
        $generatedAt = now()->toDayDateTimeString();
        $headCells = collect($headers)
            ->map(fn ($header) => '<th style="padding:8px;border:1px solid #e5e7eb;text-align:left;background:#f9fafb;">' . e($header) . '</th>')
            ->implode('');

        $bodyRows = collect($rows)->map(function ($row) {
            return '<tr>' . collect($row)->map(fn ($cell) => '<td style="padding:8px;border:1px solid #e5e7eb;">' . e($cell) . '</td>')->implode('') . '</tr>';
        })->implode('');

        return <<<HTML
<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>{$title}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin-bottom: 0; }
        .meta { font-size: 12px; color: #6b7280; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
    </style>
</head>
<body>
    <h1>{$title}</h1>
    <p class="meta">Generated on {$generatedAt}</p>
    <table>
        <thead>
            <tr>{$headCells}</tr>
        </thead>
        <tbody>
            {$bodyRows}
        </tbody>
    </table>
</body>
</html>
HTML;
    }

    protected function resolveTopProducts(Vendor $vendor, int $limit = 5): array
    {
        $items = OrderItem::query()
            ->selectRaw('order_items.product_id, COALESCE(MAX(order_items.product_name), MAX(products.name)) as name, SUM(order_items.quantity) as qty_sold, SUM(order_items.total) as revenue')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.vendor_id', $vendor->id)
            ->where('orders.payment_status', 'paid')
            ->groupBy('order_items.product_id')
            ->orderByDesc('qty_sold')
            ->limit($limit)
            ->get();

        return $items->map(function ($r) {
            return [
                'product_id' => (int) $r->product_id,
                'name' => (string) $r->name,
                'qty_sold' => (int) $r->qty_sold,
                'revenue' => (float) $r->revenue,
            ];
        })->all();
    }

    public function driverDirectory(Request $request)
    {
        $this->currentVendor();

        $search = trim((string) $request->get('search', ''));
        $limit = min(100, max(10, (int) $request->get('limit', 50)));

        $query = User::query()
            ->where('role', 'driver')
            ->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query
            ->limit($limit)
            ->get(['id', 'name', 'email', 'phone', 'is_active', 'last_login_at']);

        return response()->json([
            'drivers' => $drivers->map(fn (User $driver) => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'is_active' => (bool) $driver->is_active,
                'last_login_at' => $driver->last_login_at,
            ])
        ]);
    }
}

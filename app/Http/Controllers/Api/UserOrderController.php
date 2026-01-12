<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\DeliveryAssignmentService;

class UserOrderController extends Controller
{
    /**
     * List the authenticated user's orders with basic status fields.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with(['vendor:id,business_name', 'orderItems:id,order_id'])
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $orders->getCollection()->transform(function (Order $order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'total_amount' => (float) $order->total_amount,
                'created_at' => $order->created_at,
                'vendor' => $order->vendor ? [
                    'id' => $order->vendor->id,
                    'business_name' => $order->vendor->business_name,
                ] : null,
                'items_count' => $order->order_items_count ?? ($order->relationLoaded('orderItems') ? $order->orderItems->count() : null),
            ];
        });

        return response()->json($orders);
    }

    /**
     * Show a single order (must belong to the authenticated user).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $order = Order::query()
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->with([
                'vendor:id,business_name',
                'orderItems:id,order_id,product_id,product_name,product_sku,price,quantity,total',
            ])
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Fetch the latest order payment (if any)
        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('payment_type', Payment::TYPE_ORDER)
            ->latest('id')
            ->first();

        $data = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'subtotal' => (float) $order->subtotal,
            'tax_amount' => (float) ($order->tax_amount ?? 0),
            'shipping_amount' => (float) ($order->shipping_amount ?? 0),
            'discount_amount' => (float) ($order->discount_amount ?? 0),
            'total_amount' => (float) $order->total_amount,
            'created_at' => $order->created_at,
            'vendor' => $order->vendor ? [
                'id' => $order->vendor->id,
                'business_name' => $order->vendor->business_name,
            ] : null,
            'items' => $order->orderItems->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->product_name,
                    'sku' => $item->product_sku,
                    'price' => (float) $item->price,
                    'quantity' => (int) $item->quantity,
                    'total' => (float) $item->total,
                ];
            }),
            'payment' => $payment ? [
                'id' => $payment->id,
                'status' => $payment->status,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'reference_number' => $payment->reference_number,
                'method' => $payment->payment_method,
            ] : null,
        ];

        return response()->json($data);
    }

    /**
     * Create an order from a posted cart for the authenticated user.
     * Expects a single-vendor cart and computes totals from DB prices.
     */
    public function store(Request $request, DeliveryAssignmentService $deliveryService): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'sometimes|nullable|string',
            'billing_address' => 'sometimes|array',
            'shipping_address' => 'sometimes|array',
            'delivery_requested' => 'sometimes|boolean',
            'delivery_request_note' => 'sometimes|nullable|string|max:500',
        ]);

        $user = $request->user();

        // Load products keyed by id and ensure single vendor
        $productIds = collect($validated['items'])->pluck('product_id')->unique()->values();
        $products = Product::with(['vendor'])
            ->whereIn('id', $productIds)
            ->whereProductStatus('active')
            ->get()
            ->keyBy('id');

        if ($products->count() !== $productIds->count()) {
            return response()->json([
                'message' => 'Some products are unavailable or inactive',
            ], 422);
        }

        $vendorIds = $products->pluck('vendor_id')->unique()->values();
        if ($vendorIds->count() > 1) {
            return response()->json([
                'message' => 'Please checkout items from a single vendor at a time.',
            ], 422);
        }

        $vendorId = $vendorIds->first();
        $firstProduct = $products->first();
        $currency = Currency::getDefault() ?? Currency::query()->first();
        if (!$currency) {
            return response()->json([
                'message' => 'Currency configuration missing. Please contact support.',
            ], 500);
        }

        // Compute totals using DB prices
        $lineItems = [];
        $subtotal = 0.0;
        foreach ($validated['items'] as $item) {
            $p = $products->get($item['product_id']);
            $qty = (int) $item['quantity'];
            $unit = $p->sale_price !== null ? (float) $p->sale_price : (float) $p->price;
            $total = $unit * $qty;
            $subtotal += $total;
            $lineItems[] = [
                'product' => $p,
                'quantity' => $qty,
                'unit' => $unit,
                'total' => $total,
            ];
        }

        $hasCashbackProducts = $products->contains(fn ($p) => (bool) $p->can_have_cashback);
        $hasMilesProducts = $products->contains(fn ($p) => (bool) $p->can_have_miles);
        $orderRewardType = $hasCashbackProducts ? 'cashback' : ($hasMilesProducts ? 'miles' : 'none');

        DB::beginTransaction();
        try {
            $orderData = [
                'user_id' => $user->id,
                'vendor_id' => $vendorId,
                'category_id' => $firstProduct->category_id ?? Category::query()->value('id'),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $subtotal,
                'status' => 'pending',
                'payment_status' => 'pending',
            ];

            // Optional columns
            $commissionRate = $firstProduct->vendor->commission_rate ?? Setting::get('default_commission_rate', 10);
            if (Schema::hasColumn('orders', 'commission_rate')) {
                $orderData['commission_rate'] = $commissionRate;
            }
            if (Schema::hasColumn('orders', 'commission_amount')) {
                $orderData['commission_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'vendor_amount')) {
                $orderData['vendor_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'toonga_amount')) {
                $orderData['toonga_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'reward_type')) {
                $orderData['reward_type'] = $orderRewardType;
            }
            if (Schema::hasColumn('orders', 'reward_amount')) {
                $orderData['reward_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'cashback_amount')) {
                $orderData['cashback_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'currency_id')) {
                $orderData['currency_id'] = $currency->id;
            }
            if (Schema::hasColumn('orders', 'payment_method')) {
                $orderData['payment_method'] = 'mobile_money';
            }
            if (Schema::hasColumn('orders', 'payment_transaction_id')) {
                $orderData['payment_transaction_id'] = null;
            }
            if (Schema::hasColumn('orders', 'payment_reference')) {
                $orderData['payment_reference'] = null;
            }
            if (Schema::hasColumn('orders', 'billing_address')) {
                $orderData['billing_address'] = $validated['billing_address'] ?? [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                ];
            }
            if (Schema::hasColumn('orders', 'shipping_address')) {
                $orderData['shipping_address'] = $validated['shipping_address'] ?? [
                    'name' => $user->name,
                    'phone' => $user->phone,
                ];
            }
            if (Schema::hasColumn('orders', 'notes')) {
                $orderData['notes'] = $validated['notes'] ?? null;
            }

            $order = Order::create($orderData);

            foreach ($lineItems as $li) {
                /** @var Product $p */
                $p = $li['product'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'product_sku' => $p->sku ?? null,
                    'price' => $li['unit'],
                    'quantity' => $li['quantity'],
                    'total' => $li['total'],
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Unable to create order',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }

        if (!empty($validated['delivery_requested'])) {
            $deliveryService->requestDelivery(
                $order->fresh(),
                $user->id,
                $validated['delivery_request_note'] ?? null,
                true
            );
        }

        // Minimal response for client
        return response()->json([
            'message' => 'Order created',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'total_amount' => (float) $order->total_amount,
                'vendor_id' => $order->vendor_id,
                'created_at' => $order->created_at,
            ]
        ], 201);
    }

    /**
     * Cancel an order owned by the user if still pending.
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $order = Order::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Only pending orders can be cancelled'], 422);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Paid orders cannot be cancelled'], 422);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Order cancelled',
            'order' => [
                'id' => $order->id,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
            ]
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class SimpleOrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Order::with(['user','vendor','orderItems.product']);

            if ($request->filled('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }
            if ($request->filled('payment_status') && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($sub) use ($search) {
                          $sub->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            $orders = $query->orderByDesc('created_at')->limit(500)->get();
            $defaultCurrency = config('services.momo.currency', 'RWF');

            return response()->json($orders->map(function ($order) use ($defaultCurrency) {
                $items = $order->orderItems ?? collect();
                $names = $items->map(function ($item) {
                    return optional($item->product)->name ?? ($item->product_name ?? null);
                })->filter()->values();
                $preview = $names->take(3)->values();

                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->user->name ?? data_get($order, 'billing_address.name'),
                    'customer_email' => $order->user->email ?? data_get($order, 'billing_address.email'),
                    'customer_phone' => $order->user->phone ?? data_get($order, 'billing_address.phone'),
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'total' => (float) ($order->total_amount ?? 0),
                    'currency_code' => $defaultCurrency,
                    'invoice_url' => url('/admin/orders/' . $order->id . '/invoice'),
                    'items_count' => $items->count(),
                    'item_names' => $preview,
                    'items_extra_count' => max(0, $names->count() - $preview->count()),
                    'created_at' => $order->created_at,
                ];
            }));
        } catch (\Exception $e) {
            \Log::error('admin.simple_orders_index_failed', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch orders'], 500);
        }
    }

    public function show($id)
    {
        try {
            $order = Order::with(['user','vendor','orderItems.product'])->findOrFail($id);
            $defaultCurrency = config('services.momo.currency', 'RWF');

            $items = ($order->orderItems ?? collect())->map(function ($item) use ($defaultCurrency) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name ?? $item->product_name ?? 'N/A',
                    'price' => (float) ($item->price ?? 0),
                    'quantity' => (int) ($item->quantity ?? 1),
                    'currency' => $defaultCurrency,
                ];
            })->values();

            return response()->json([
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->user->name ?? data_get($order, 'billing_address.name'),
                'customer_email' => $order->user->email ?? data_get($order, 'billing_address.email'),
                'customer_phone' => $order->user->phone ?? data_get($order, 'billing_address.phone'),
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'total' => (float) ($order->total_amount ?? 0),
                'currency_code' => $defaultCurrency,
                'invoice_url' => url('/admin/orders/' . $order->id . '/invoice'),
                'subtotal' => (float) ($order->subtotal ?? 0),
                'tax' => (float) ($order->tax_amount ?? 0),
                'shipping_cost' => (float) ($order->shipping_amount ?? 0),
                'discount' => (float) ($order->discount_amount ?? 0),
                'commission_amount' => (float) ($order->commission_amount ?? 0),
                'vendor_amount' => (float) ($order->vendor_amount ?? 0),
                'toonga_amount' => (float) ($order->toonga_amount ?? 0),
                'cashback_amount' => (float) ($order->cashback_amount ?? 0),
                'reward_amount' => (float) ($order->reward_amount ?? 0),
                'reward_type' => $order->reward_type ?? 'none',
                'created_at' => $order->created_at,
                'shipping_address' => is_array($order->shipping_address) ? implode(', ', array_filter($order->shipping_address)) : (string) ($order->shipping_address ?? ''),
                'items' => $items,
                'items_count' => $items->count(),
            ]);
        } catch (\Exception $e) {
            \Log::error('admin.simple_orders_show_failed', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Order not found'], 404);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Order::with(['user', 'vendor', 'orderItems.product']);

            if ($request->status && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->payment_status && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->search) {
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

            $orders = $query->orderByDesc('created_at')->paginate(50);
            $defaultCurrency = config('services.momo.currency', 'RWF');

            $orders->getCollection()->transform(function ($order) use ($defaultCurrency) {
                $items = $order->orderItems ?? collect();

                // Build product name preview for list view
                $names = $items->map(function ($item) {
                    return optional($item->product)->name ?? ($item->product_name ?? null);
                })->filter()->values();

                $preview = $names->take(3)->values();

                $order->items_count = $items->count();
                $order->item_names = $preview; // array of up to 3 names
                $order->items_extra_count = max(0, $names->count() - $preview->count());

                $order->total = (float) ($order->total_amount ?? 0);
                $order->currency_code = $defaultCurrency;
                $order->customer_name = $order->user->name ?? data_get($order->billing_address, 'name');
                $order->customer_email = $order->user->email ?? data_get($order->billing_address, 'email');
                $order->customer_phone = $order->user->phone ?? data_get($order->billing_address, 'phone');
                $order->vendor_name = $order->vendor->business_name ?? null;

                unset($order->orderItems);

                return $order;
            });

            return response()->json($orders);
        } catch (\Exception $e) {
            \Log::error('Error fetching orders: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch orders'], 500);
        }
    }

    public function show($id)
    {
        try {
            $order = Order::with(['user', 'vendor', 'orderItems.product'])->findOrFail($id);

            $items = $order->orderItems ?? collect();
            $defaultCurrency = config('services.momo.currency', 'RWF');

            $order->items = $items->map(function ($item) use ($defaultCurrency, $order) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name ?? $item->product_name ?? 'N/A',
                    'price' => (float) ($item->price ?? 0),
                    'quantity' => (int) ($item->quantity ?? 1),
                    'currency' => $defaultCurrency,
                ];
            })->values();

            $order->items_count = $items->count();
            $order->total = (float) ($order->total_amount ?? 0);
            $order->currency_code = $defaultCurrency;
            $order->customer_name = $order->user->name ?? data_get($order->billing_address, 'name');
            $order->customer_email = $order->user->email ?? data_get($order->billing_address, 'email');
            $order->customer_phone = $order->user->phone ?? data_get($order->billing_address, 'phone');
            $order->vendor_name = $order->vendor->business_name ?? null;
            $order->subtotal = (float) ($order->subtotal ?? $order->total);
            $order->tax = (float) ($order->tax_amount ?? 0);
            $order->shipping_cost = (float) ($order->shipping_amount ?? 0);
            $order->discount = (float) ($order->discount_amount ?? 0);
            $order->billing_address = $this->formatAddress($order->billing_address);
            $order->shipping_address = $this->formatAddress($order->shipping_address);

            unset($order->orderItems);

            return response()->json($order);
        } catch (\Exception $e) {
            \Log::error('Error fetching order: ' . $e->getMessage());
            return response()->json(['error' => 'Order not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);

            $validated = $request->validate([
                'status' => 'sometimes|string|in:pending,processing,shipped,delivered,completed,cancelled',
                'payment_status' => 'sometimes|string|in:pending,paid,failed,refunded',
                'tracking_number' => 'sometimes|nullable|string',
                'notes' => 'sometimes|nullable|string',
            ]);

            $oldStatus = $order->status;
            $oldPayment = $order->payment_status;

            $order->update($validated);

            // Send notifications on status/payment change
            if ($order->user_id) {
                $notify = new NotificationService();
                if (array_key_exists('status', $validated) && $oldStatus !== $order->status) {
                    $notify->sendToUser(
                        $order->user_id,
                        "Order {$order->order_number} is now {$order->status}",
                        "Status changed from {$oldStatus} to {$order->status}",
                        [
                            'type' => 'order',
                            'category' => 'nightlife',
                            'data' => [
                                'order_id' => $order->id,
                                'order_number' => $order->order_number,
                                'status' => $order->status,
                            ],
                        ]
                    );
                }
                if (array_key_exists('payment_status', $validated) && $oldPayment !== $order->payment_status) {
                    $notify->sendToUser(
                        $order->user_id,
                        "Payment {$order->payment_status}",
                        "Order {$order->order_number} payment is {$order->payment_status}",
                        [
                            'type' => 'payment',
                            'category' => 'nightlife',
                            'data' => [
                                'order_id' => $order->id,
                                'order_number' => $order->order_number,
                                'payment_status' => $order->payment_status,
                            ],
                        ]
                    );
                }
            }

            return response()->json($order);
        } catch (\Exception $e) {
            \Log::error('Error updating order: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update order'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);

            // Only allow deletion of cancelled orders
            if ($order->status !== 'cancelled') {
                return response()->json(['error' => 'Only cancelled orders can be deleted'], 400);
            }

            $order->delete();

            return response()->json(['message' => 'Order deleted successfully']);
        } catch (\Exception $e) {
            \Log::error('Error deleting order: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete order'], 500);
        }
    }

    private function formatAddress($address): ?string
    {
        if (!$address) {
            return null;
        }

        if (is_array($address)) {
            return implode(', ', array_filter($address));
        }

        return (string) $address;
    }
}

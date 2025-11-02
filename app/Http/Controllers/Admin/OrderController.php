<?php\n\nnamespace App\Http\Controllers\Admin;\n\nuse App\Http\Controllers\Controller;\nuse Illuminate\Http\Request;\nuse App\Models\Order;\nuse Illuminate\Support\Facades\DB;\n\nclass OrderController extends Controller\n{\n    public function index(Request $request)
    {
        try {
            $query = Order::with(['user','vendor','orderItems.product']);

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
\n    public function show($id)\n    {\n        try {\n            $order = Order::with(['user','vendor','orderItems.product'])->findOrFail($id);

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
        }\n    }\n\n    public function update(Request $request, $id)\n    {\n        try {\n            $order = Order::findOrFail($id);\n            \n            $validated = $request->validate([\n                'status' => 'sometimes|string|in:pending,processing,shipped,delivered,completed,cancelled',\n                'payment_status' => 'sometimes|string|in:pending,paid,failed,refunded',\n                'tracking_number' => 'sometimes|nullable|string',\n                'notes' => 'sometimes|nullable|string',\n            ]);\n\n            $order->update($validated);\n\n            return response()->json($order);\n        } catch (\Exception $e) {\n            \Log::error('Error updating order: ' . $e->getMessage());\n            return response()->json(['error' => 'Failed to update order'], 500);\n        }\n    }\n\n    public function destroy($id)\n    {\n        try {\n            $order = Order::findOrFail($id);\n            \n            // Only allow deletion of cancelled orders\n            if ($order->status !== 'cancelled') {\n                return response()->json(['error' => 'Only cancelled orders can be deleted'], 400);\n            }\n\n            $order->delete();\n\n            return response()->json(['message' => 'Order deleted successfully']);\n        } catch (\Exception $e) {\n            \Log::error('Error deleting order: ' . $e->getMessage());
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



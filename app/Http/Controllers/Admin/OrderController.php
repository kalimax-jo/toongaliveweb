<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Order::with(['user', 'items.product']);

            // Apply filters
            if ($request->status && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->payment_status && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_email', 'like', "%{$search}%");
                });
            }

            $orders = $query->orderBy('created_at', 'desc')->paginate(50);

            // Transform orders to include calculated fields
            $orders->getCollection()->transform(function ($order) {
                $order->items_count = $order->items ? $order->items->count() : 0;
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
            $order = Order::with(['user', 'items.product'])->findOrFail($id);
            
            // Add computed fields
            $order->items_count = $order->items ? $order->items->count() : 0;
            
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

            $order->update($validated);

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
}

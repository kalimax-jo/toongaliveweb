<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MilesTransaction;
use App\Models\Order;
use App\Models\SalesTicket;
use App\Models\UserAddress;
use App\Models\UserCard;
use App\Models\UserMiles;
use App\Models\UserMomoAccount;
use Illuminate\Http\Request;

class AccountOverviewController extends Controller
{
    public function overview(Request $request)
    {
        $user = $request->user();

        $ordersQuery = Order::query()
            ->where('user_id', $user->id);

        $totalOrders = (clone $ordersQuery)->count();
        $deliveredOrders = (clone $ordersQuery)->where('status', 'delivered')->count();
        $openOrders = max(0, $totalOrders - $deliveredOrders);

        $recentOrders = (clone $ordersQuery)
            ->with(['vendor:id,business_name', 'orderItems:id,order_id,product_name,quantity', 'user:id,name,phone'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $activeDeliveries = Order::query()
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->whereNull('pickup_status')
                    ->orWhere('pickup_status', '!=', 'delivered');
            })
            ->with('user:id,name,phone')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get(['id', 'order_number', 'pickup_status', 'driver_name', 'driver_phone', 'shipping_address', 'created_at', 'delivery_confirmed_at', 'user_id']);

        $miles = UserMiles::where('user_id', $user->id)->first();
        $milesHistory = MilesTransaction::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['id', 'type', 'amount', 'description', 'balance_after', 'created_at']);

        $mobileMoney = UserMomoAccount::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->get(['id', 'name', 'provider', 'phone', 'last4', 'is_default', 'created_at']);

        $cards = UserCard::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->get(['id', 'brand', 'masked', 'last4', 'expiry_month', 'expiry_year', 'is_default', 'created_at']);

        $addresses = UserAddress::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->get(['id', 'label', 'address_line1', 'address_line2', 'city', 'state', 'country', 'phone', 'is_default', 'meta']);

        $tickets = SalesTicket::where('user_id', $user->id)
            ->whereIn('requester_type', ['client', 'user', 'customer'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['id', 'ticket_number', 'subject', 'status', 'priority', 'created_at']);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'joined_at' => $user->created_at,
            ],
            'orders' => [
                'counts' => [
                    'total' => $totalOrders,
                    'delivered' => $deliveredOrders,
                    'open' => $openOrders,
                ],
                'recent' => $recentOrders->map(fn (Order $order) => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'total_amount' => (float) $order->total_amount,
                    'created_at' => $order->created_at,
                    'vendor' => $order->vendor?->business_name,
                    'customer' => $order->user?->name,
                    'customer_phone' => $order->user?->phone,
                    'pickup_status' => $order->pickup_status,
                    'items' => $order->orderItems->map(fn ($item) => [
                        'name' => $item->product_name,
                        'quantity' => (int) $item->quantity,
                    ]),
                    'shipping_address' => $order->shipping_address,
                ]),
            ],
            'deliveries' => [
                'active' => $activeDeliveries->map(fn (Order $order) => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'pickup_status' => $order->pickup_status,
                    'driver_name' => $order->driver_name,
                    'driver_phone' => $order->driver_phone,
                    'customer_phone' => $order->user?->phone,
                    'shipping_address' => $order->shipping_address,
                    'created_at' => $order->created_at,
                    'delivery_confirmed_at' => $order->delivery_confirmed_at,
                ]),
                'count' => $activeDeliveries->count(),
            ],
            'miles' => [
                'total' => (int) ($miles->total_miles ?? 0),
                'available' => (int) ($miles->available_miles ?? 0),
                'used' => (int) ($miles->used_miles ?? 0),
                'history' => $milesHistory->map(fn ($entry) => [
                    'id' => $entry->id,
                    'type' => $entry->type,
                    'amount' => (int) $entry->amount,
                    'description' => $entry->description,
                    'balance_after' => (int) $entry->balance_after,
                    'created_at' => $entry->created_at,
                ]),
            ],
            'payments' => [
                'mobile_money' => $mobileMoney,
                'cards' => $cards,
            ],
            'addresses' => $addresses,
            'support' => [
                'tickets' => $tickets,
            ],
        ]);
    }
}

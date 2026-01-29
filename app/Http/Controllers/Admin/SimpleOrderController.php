<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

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

            $orderRows = $orders->map(function ($order) use ($defaultCurrency) {
                $items = $order->orderItems ?? collect();
                $names = $items->map(function ($item) {
                    return optional($item->product)->name ?? ($item->product_name ?? null);
                })->filter()->values();
                $preview = $names->take(3)->values();

                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'display_id' => $order->order_number ?? $order->id,
                    'order_key' => 'order-' . $order->id,
                    'order_type' => 'order',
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
            })->values();

            $experienceRows = $this->buildExperienceRows($request, $defaultCurrency);

            $merged = $orderRows->concat($experienceRows)
                ->sortByDesc('created_at')
                ->values();

            return response()->json($merged);
        } catch (\Exception $e) {
            \Log::error('admin.simple_orders_index_failed', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch orders'], 500);
        }
    }

    public function show($id)
    {
        try {
            $key = (string) $id;
            if (str_starts_with($key, 'exp-')) {
                $bookingId = (int) substr($key, 4);
                return response()->json($this->buildExperienceDetail($bookingId));
            }
            if (str_starts_with($key, 'order-')) {
                $id = (int) substr($key, 6);
            }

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
                'display_id' => $order->order_number ?? $order->id,
                'order_key' => 'order-' . $order->id,
                'order_type' => 'order',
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

    protected function buildExperienceRows(Request $request, string $defaultCurrency)
    {
        $query = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->select([
                'b.id',
                'b.booking_ref',
                'b.status',
                'b.total',
                'b.guests_count',
                'b.created_at',
                'u.name as user_name',
                'u.email as user_email',
                'u.phone as user_phone',
                'e.title as experience_title',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('b.booking_ref', 'like', "%{$search}%")
                    ->orWhere('b.id', 'like', "%{$search}%")
                    ->orWhere('u.name', 'like', "%{$search}%")
                    ->orWhere('u.email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $status = $request->status;
            $mapped = match ($status) {
                'pending', 'processing', 'shipped' => ['pending'],
                'completed', 'delivered' => ['paid', 'used'],
                'cancelled' => ['cancelled', 'refunded', 'expired'],
                default => [],
            };
            if (!empty($mapped)) {
                $query->whereIn('b.status', $mapped);
            }
        }

        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $status = $request->payment_status;
            $mapped = match ($status) {
                'paid' => ['paid', 'used'],
                'pending' => ['pending'],
                'failed' => ['cancelled', 'refunded', 'expired'],
                default => [],
            };
            if (!empty($mapped)) {
                $query->whereIn('b.status', $mapped);
            }
        }

        $bookings = $query->orderByDesc('b.created_at')->limit(500)->get();

        return $bookings->map(function ($booking) use ($defaultCurrency) {
            $statusMapped = match ($booking->status) {
                'paid', 'used' => 'completed',
                'cancelled', 'refunded', 'expired' => 'cancelled',
                default => 'pending',
            };
            $paymentMapped = match ($booking->status) {
                'paid', 'used' => 'paid',
                'pending' => 'pending',
                default => 'failed',
            };

            return [
                'id' => $booking->id,
                'order_number' => $booking->booking_ref,
                'display_id' => $booking->booking_ref,
                'order_key' => 'exp-' . $booking->id,
                'order_type' => 'experience',
                'customer_name' => $booking->user_name,
                'customer_email' => $booking->user_email,
                'customer_phone' => $booking->user_phone,
                'status' => $statusMapped,
                'payment_status' => $paymentMapped,
                'source_status' => $booking->status,
                'total' => (float) ($booking->total ?? 0),
                'currency_code' => $defaultCurrency,
                'invoice_url' => url('/admin/experience/bookings/' . $booking->id . '/pdf'),
                'items_count' => 1,
                'item_names' => [$booking->experience_title ?? 'Experience'],
                'items_extra_count' => 0,
                'created_at' => $booking->created_at,
            ];
        })->values();
    }

    protected function buildExperienceDetail(int $bookingId): array
    {
        $defaultCurrency = config('services.momo.currency', 'RWF');
        $booking = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->select([
                'b.*',
                'e.title as experience_title',
                'u.name as user_name',
                'u.email as user_email',
                'u.phone as user_phone',
            ])
            ->where('b.id', $bookingId)
            ->first();

        if (!$booking) {
            throw new \RuntimeException('Experience booking not found');
        }

        $statusMapped = match ($booking->status) {
            'paid', 'used' => 'completed',
            'cancelled', 'refunded', 'expired' => 'cancelled',
            default => 'pending',
        };
        $paymentMapped = match ($booking->status) {
            'paid', 'used' => 'paid',
            'pending' => 'pending',
            default => 'failed',
        };

        $items = [
            [
                'id' => 'exp-' . $booking->id,
                'product_id' => $booking->experience_id,
                'product_name' => $booking->experience_title ?? 'Experience',
                'price' => (float) ($booking->total ?? 0),
                'quantity' => 1,
                'currency' => $defaultCurrency,
            ],
        ];

        $rewardType = 'none';
        if ((float) ($booking->cashback_amount ?? 0) > 0 && (int) ($booking->miles_earned ?? 0) > 0) {
            $rewardType = 'both';
        } elseif ((float) ($booking->cashback_amount ?? 0) > 0) {
            $rewardType = 'cashback';
        } elseif ((int) ($booking->miles_earned ?? 0) > 0) {
            $rewardType = 'miles';
        }

        return [
            'id' => $booking->id,
            'order_number' => $booking->booking_ref,
            'display_id' => $booking->booking_ref,
            'order_key' => 'exp-' . $booking->id,
            'order_type' => 'experience',
            'customer_name' => $booking->user_name,
            'customer_email' => $booking->user_email,
            'customer_phone' => $booking->user_phone,
            'status' => $statusMapped,
            'payment_status' => $paymentMapped,
            'source_status' => $booking->status,
            'total' => (float) ($booking->total ?? 0),
            'currency_code' => $defaultCurrency,
            'invoice_url' => url('/admin/experience/bookings/' . $booking->id . '/pdf'),
            'subtotal' => (float) ($booking->subtotal ?? 0),
            'tax' => 0,
            'shipping_cost' => 0,
            'discount' => 0,
            'commission_amount' => (float) ($booking->commission_amount ?? 0),
            'vendor_amount' => (float) ($booking->vendor_amount ?? 0),
            'toonga_amount' => (float) ($booking->toonga_amount ?? 0),
            'cashback_amount' => (float) ($booking->cashback_amount ?? 0),
            'reward_amount' => (float) ($booking->miles_earned ?? 0),
            'miles_earned' => (int) ($booking->miles_earned ?? 0),
            'reward_type' => $rewardType,
            'created_at' => $booking->created_at,
            'shipping_address' => '',
            'items' => $items,
            'items_count' => count($items),
        ];
    }
}

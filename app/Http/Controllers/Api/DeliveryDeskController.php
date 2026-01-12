<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\DeliveryAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DeliveryDeskController extends Controller
{
    public function index(Request $request)
    {
        $base = Order::query()
            ->where(function ($q) {
                $q->whereNotNull('delivery_requested_at')
                    ->orWhereNotNull('driver_id')
                    ->orWhereNotNull('pickup_status');
            });

        $summary = [
            'pending' => (clone $base)->where('delivery_request_status', 'pending')->count(),
            'approved' => (clone $base)->where('delivery_request_status', 'approved')->count(),
            'rejected' => (clone $base)->where('delivery_request_status', 'rejected')->count(),
            'assigned' => (clone $base)->whereNotNull('driver_id')->count(),
            'unassigned' => (clone $base)->where('delivery_request_status', 'approved')->whereNull('driver_id')->count(),
        ];

        $query = (clone $base)->with([
            'user:id,name,email,phone',
            'driver:id,name,email,phone,is_active,last_login_at',
            'vendor:id,business_name',
        ])->withCount('orderItems');

        $search = trim((string) $request->get('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $status = strtolower((string) $request->get('request_status', ''));
        if ($status !== '' && $status !== 'all') {
            $query->where('delivery_request_status', $status);
        }

        $pickupStatus = strtolower((string) $request->get('pickup_status', ''));
        if ($pickupStatus !== '' && $pickupStatus !== 'all') {
            $query->where('pickup_status', $pickupStatus);
        }

        if ($request->filled('driver_id')) {
            $query->where('driver_id', (int) $request->get('driver_id'));
        }

        $limit = min(200, max(10, (int) $request->get('limit', 100)));
        $orders = $query
            ->orderByDesc('delivery_requested_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'summary' => $summary,
            'orders' => $orders->map(fn (Order $order) => $this->transformOrder($order)),
        ]);
    }

    public function drivers(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $limit = min(200, max(10, (int) $request->get('limit', 80)));

        $query = User::query()
            ->where('role', 'driver')
            ->select('users.*')
            ->selectSub(
                Order::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('driver_id', 'users.id')
                    ->where(function ($q) {
                        $q->whereNull('pickup_status')
                            ->orWhere('pickup_status', '!=', 'delivered');
                    })
                    ->whereNotIn('status', ['cancelled']),
                'active_deliveries_count'
            )
            ->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query->limit($limit)->get();

        return response()->json([
            'drivers' => $drivers->map(fn (User $driver) => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'is_active' => (bool) $driver->is_active,
                'last_login_at' => $driver->last_login_at,
                'active_deliveries_count' => (int) ($driver->active_deliveries_count ?? 0),
            ]),
        ]);
    }

    public function update(Request $request, Order $order, DeliveryAssignmentService $assigner)
    {
        return response()->json([
            'message' => 'Delivery updates are managed by drivers only.',
        ], 403);

        $data = $request->validate([
            'delivery_request_status' => 'nullable|string|in:pending,approved,rejected',
            'delivery_request_note' => 'nullable|string|max:1000',
            'driver_id' => 'nullable|integer',
            'auto_assign' => 'nullable|boolean',
            'pickup_status' => 'nullable|string|in:awaiting_pickup,picked_up,delivered',
        ]);

        $actorId = (int) ($request->user()?->id ?? 0);
        $previousDriverId = (int) ($order->driver_id ?? 0);
        $assignedDriver = null;

        if (array_key_exists('delivery_request_note', $data) && Schema::hasColumn('orders', 'delivery_request_note')) {
            $order->delivery_request_note = $data['delivery_request_note'];
        }

        if (!empty($data['pickup_status'])) {
            $order->pickup_status = $data['pickup_status'];
            if ($data['pickup_status'] === 'picked_up' && !$order->picked_up_at) {
                $order->picked_up_at = now();
            }
        }

        if (array_key_exists('delivery_request_status', $data)) {
            $status = $data['delivery_request_status'];
            $order->delivery_request_status = $status;

            if ($status === 'approved') {
                $order->delivery_approved_at = now();
                $order->delivery_approved_by = $actorId ?: null;
                $order->delivery_rejected_at = null;
                $order->delivery_rejected_by = null;
                if (!$order->delivery_requested_at) {
                    $order->delivery_requested_at = now();
                }
            } elseif ($status === 'rejected') {
                $order->delivery_rejected_at = now();
                $order->delivery_rejected_by = $actorId ?: null;
                $order->delivery_approved_at = null;
                $order->delivery_approved_by = null;
                $assigner->clearDriverAssignment($order);
            } else {
                $order->delivery_approved_at = null;
                $order->delivery_approved_by = null;
                $order->delivery_rejected_at = null;
                $order->delivery_rejected_by = null;
            }
        }

        if (array_key_exists('driver_id', $data)) {
            if ($data['driver_id']) {
                $driver = User::where('role', 'driver')->find($data['driver_id']);
                if (!$driver) {
                    return response()->json(['message' => 'Driver not found.'], 422);
                }
                $assigner->applyDriverAssignment($order, $driver);
                $assignedDriver = $driver;
            } else {
                $assigner->clearDriverAssignment($order);
            }
        }

        if (!empty($data['auto_assign']) && !$assignedDriver) {
            $autoDriver = $assigner->pickAutoDriver();
            if ($autoDriver) {
                $assigner->applyDriverAssignment($order, $autoDriver);
                $assignedDriver = $autoDriver;
            }
        }

        $order->save();

        $currentDriverId = (int) ($order->driver_id ?? 0);
        if ($assignedDriver && $currentDriverId !== $previousDriverId) {
            $assigner->notifyDriverAssignment($order, $assignedDriver);
        }

        return response()->json([
            'message' => 'Delivery updated.',
            'order' => $this->transformOrder($order->fresh(['user', 'driver', 'vendor'])),
        ]);
    }

    protected function transformOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => (float) ($order->total_amount ?? 0),
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'delivery_request_status' => $order->delivery_request_status,
            'delivery_requested_at' => $order->delivery_requested_at,
            'delivery_request_note' => $order->delivery_request_note,
            'delivery_approved_at' => $order->delivery_approved_at,
            'delivery_rejected_at' => $order->delivery_rejected_at,
            'delivery_assigned_at' => $order->delivery_assigned_at,
            'pickup_status' => $order->pickup_status,
            'pickup_status_label' => $this->pickupStatusLabel($order->pickup_status),
            'created_at' => $order->created_at,
            'items_count' => $order->order_items_count ?? null,
            'customer' => [
                'name' => $order->user?->name,
                'email' => $order->user?->email,
                'phone' => $order->user?->phone,
            ],
            'driver' => $order->driver ? [
                'id' => $order->driver->id,
                'name' => $order->driver->name,
                'email' => $order->driver->email,
                'phone' => $order->driver->phone,
                'is_active' => (bool) $order->driver->is_active,
                'last_login_at' => $order->driver->last_login_at,
            ] : null,
            'vendor' => $order->vendor ? [
                'id' => $order->vendor->id,
                'name' => $order->vendor->business_name,
            ] : null,
            'shipping_address' => $this->formatAddress($order->shipping_address),
        ];
    }

    protected function pickupStatusLabel(?string $status): string
    {
        $map = [
            'awaiting_pickup' => 'Pending',
            'picked_up' => 'Picked up',
            'delivered' => 'Delivered',
        ];

        $key = strtolower((string) $status);
        return $map[$key] ?? ucfirst($key ?: 'awaiting pickup');
    }

    protected function formatAddress($address): ?string
    {
        if (!$address) {
            return null;
        }

        if (is_array($address)) {
            return implode(', ', array_filter([
                $address['line1'] ?? $address['address'] ?? null,
                $address['line2'] ?? null,
                $address['city'] ?? null,
                $address['state'] ?? null,
                $address['country'] ?? null,
            ]));
        }

        return (string) $address;
    }
}

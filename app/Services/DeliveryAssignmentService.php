<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DeliveryAssignmentService
{
    public function pickAutoDriver(): ?User
    {
        return User::query()
            ->where('role', 'driver')
            ->where('is_active', true)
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
            ->orderBy('active_deliveries_count')
            ->orderByDesc('last_login_at')
            ->orderBy('name')
            ->first();
    }

    public function applyDriverAssignment(Order $order, User $driver): void
    {
        $order->driver_id = $driver->id;
        $order->driver_name = $driver->name;
        if (!empty($driver->phone)) {
            $order->driver_phone = $driver->phone;
        }

        if (empty($order->delivery_qr_token)) {
            $order->delivery_qr_token = (string) Str::uuid();
        }

        if (Schema::hasColumn('orders', 'delivery_assigned_at')) {
            $order->delivery_assigned_at = now();
        }
    }

    public function clearDriverAssignment(Order $order): void
    {
        $order->driver_id = null;
        $order->delivery_qr_token = null;
        if (Schema::hasColumn('orders', 'delivery_assigned_at')) {
            $order->delivery_assigned_at = null;
        }
    }

    public function requestDelivery(
        Order $order,
        int $requestedById,
        ?string $note = null,
        bool $autoAssign = true
    ): Order {
        $order->delivery_request_status = 'pending';
        $order->delivery_requested_at = now();
        $order->delivery_requested_by = $requestedById;
        if (Schema::hasColumn('orders', 'delivery_request_note')) {
            $order->delivery_request_note = $note;
        }

        $driver = null;
        if ($autoAssign) {
            $driver = $this->pickAutoDriver();
            if ($driver) {
                $this->applyDriverAssignment($order, $driver);
            }
        }

        $order->save();

        $this->notifyNewRequest($order, $driver);

        return $order->fresh(['driver']);
    }

    public function notifyNewRequest(Order $order, ?User $driver = null): void
    {
        $notify = new NotificationService();
        $orderNumber = $order->order_number ?: ('#' . $order->id);
        $title = 'New delivery request';
        $body = "Order {$orderNumber} requested delivery.";

        $notify->sendToRoles(['admin', 'sales'], $title, $body, [
            'type' => 'delivery',
            'category' => 'orders',
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'delivery_request_status' => $order->delivery_request_status,
            ],
        ]);

        if ($driver) {
            $notify->sendToUser($driver->id, 'Delivery assignment', "You have a new delivery: {$orderNumber}.", [
                'type' => 'delivery',
                'category' => 'driver',
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);
        }
    }

    public function notifyDriverAssignment(Order $order, User $driver): void
    {
        $orderNumber = $order->order_number ?: ('#' . $order->id);
        $notify = new NotificationService();
        $notify->sendToUser($driver->id, 'Delivery assigned', "Order {$orderNumber} is assigned to you.", [
            'type' => 'delivery',
            'category' => 'driver',
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);
    }
}

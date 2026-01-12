<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SalesTicket;
use App\Models\SalesTicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class DriverPortalController extends Controller
{
    protected function driverUser(): ?\App\Models\User
    {
        return auth()->guard('driver')->user() ?: auth()->user();
    }

    public function me(Request $request)
    {
        $driver = $this->driverUser();

        return response()->json([
            'driver' => $driver ? $driver->only(['id', 'name', 'email', 'phone']) : null,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $driver = $this->driverUser();
        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $driver->name = $request->name;
        $driver->phone = $request->phone;

        if ($request->filled('password')) {
            $driver->password = Hash::make($request->password);
        }

        $driver->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'driver' => $driver->only(['id', 'name', 'email', 'phone']),
        ]);
    }

    public function orders(Request $request)
    {
        $driverId = (int) $request->attributes->get('driver_user_id');
        $statusFilter = strtolower((string) $request->get('status', ''));
        $search = trim((string) $request->get('search', ''));
        $limit = (int) $request->get('limit', 0);

        $query = Order::with(['user', 'vendor', 'orderItems'])
            ->where('driver_id', $driverId)
            ->orderByDesc('created_at');

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where(function ($q) use ($statusFilter) {
                $q->where('status', $statusFilter)
                    ->orWhere('pickup_status', $statusFilter);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vendor', function ($sub) use ($search) {
                        $sub->where('business_name', 'like', "%{$search}%");
                    });
            });
        }

        $summaryQuery = clone $query;

        $pickedUpCount = (clone $summaryQuery)->whereNotNull('picked_up_at')->count();
        $deliveredCount = (clone $summaryQuery)->whereNotNull('delivery_confirmed_at')->count();
        $totalCount = (clone $summaryQuery)->count();
        $pendingCount = max(0, $totalCount - $pickedUpCount);

        if ($limit > 0) {
            $query->limit($limit);
        }

        $orders = $query->get();

        return response()->json([
            'orders' => $orders->map(fn ($order) => $this->transformOrder($order)),
            'summary' => [
                'total' => $totalCount,
                'picked_up' => $pickedUpCount,
                'delivered' => $deliveredCount,
                'pending' => $pendingCount,
            ],
        ]);
    }

    public function confirmByToken(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
        ]);

        $driverId = (int) $request->attributes->get('driver_user_id');
        $order = Order::where('delivery_qr_token', $data['token'])->first();

        if (!$order) {
            return response()->json(['message' => 'Invalid pickup token.'], 422);
        }

        if ((int) ($order->driver_id ?? 0) !== $driverId) {
            return response()->json(['message' => 'This delivery is not assigned to you.'], 403);
        }

        if ($order->delivery_confirmed_at) {
            return response()->json([
                'message' => 'Delivery already confirmed.',
                'order' => $this->transformOrder($order),
            ]);
        }

        if ($order->picked_up_at) {
            return response()->json([
                'message' => 'Pickup already confirmed.',
                'order' => $this->transformOrder($order),
            ]);
        }

        $order->pickup_status = 'picked_up';
        $order->picked_up_at = now();
        if (in_array($order->status, ['pending', 'confirmed'], true)) {
            $order->status = 'processing';
        }
        $order->save();

        return response()->json([
            'message' => 'Pickup confirmed successfully.',
            'order' => $this->transformOrder($order->fresh()),
        ]);
    }

    public function confirmDelivered(Request $request, Order $order)
    {
        $driverId = (int) $request->attributes->get('driver_user_id');

        if ((int) ($order->driver_id ?? 0) !== $driverId) {
            return response()->json(['message' => 'This delivery is not assigned to you.'], 403);
        }

        if ($order->delivery_confirmed_at) {
            return response()->json([
                'message' => 'Delivery already confirmed.',
                'order' => $this->transformOrder($order),
            ]);
        }

        if (!$order->picked_up_at) {
            return response()->json(['message' => 'Pickup must be confirmed first.'], 422);
        }

        $order->delivery_confirmed_at = now();
        $order->pickup_status = 'delivered';
        $order->status = 'delivered';
        $order->delivered_at = $order->delivered_at ?? now();
        $order->save();

        return response()->json([
            'message' => 'Delivery confirmed successfully.',
            'order' => $this->transformOrder($order->fresh()),
        ]);
    }

    public function supportTickets(Request $request)
    {
        $driver = $this->driverUser();
        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $perPage = min(50, max(5, (int) $request->get('per_page', 10)));
        $statusFilter = strtolower((string) $request->get('status', 'all'));

        $query = SalesTicket::with(['comments' => function ($q) {
            $q->orderBy('created_at');
        }])
            ->where('requester_type', 'driver')
            ->where('user_id', $driver->id)
            ->orderByDesc('created_at');

        if ($statusFilter !== 'all' && $statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $tickets = $query->paginate($perPage);
        $tickets->getCollection()->transform(fn ($ticket) => $this->transformTicket($ticket));

        return response()->json([
            'tickets' => $tickets->items(),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ],
        ]);
    }

    public function storeTicket(Request $request)
    {
        $driver = $this->driverUser();
        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'priority' => 'required|string|in:low,normal,high,urgent',
            'description' => 'required|string',
        ]);

        $ticket = SalesTicket::create([
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'open',
            'requester_type' => 'driver',
            'user_id' => $driver->id,
            'requester_name' => $driver->name,
            'requester_email' => $driver->email,
        ])->load('comments');

        return response()->json([
            'message' => 'Ticket created successfully.',
            'ticket' => $this->transformTicket($ticket),
        ], 201);
    }

    public function addTicketComment(Request $request, SalesTicket $ticket)
    {
        $driver = $this->driverUser();
        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if ($ticket->requester_type !== 'driver' || (int) $ticket->user_id !== (int) $driver->id) {
            return response()->json(['message' => 'You cannot update this ticket.'], 403);
        }

        $data = $request->validate([
            'body' => 'required|string',
        ]);

        $comment = SalesTicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $driver->id,
            'author_name' => $driver->name,
            'author_role' => 'driver',
            'body' => $data['body'],
        ]);

        $ticket->load('comments');

        return response()->json([
            'message' => 'Comment added.',
            'ticket' => $this->transformTicket($ticket),
            'comment' => $this->transformComment($comment),
        ]);
    }

    protected function transformOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer' => $order->user?->name,
            'vendor' => $order->vendor?->business_name,
            'total_amount' => $order->total_amount,
            'status' => $order->status,
            'pickup_status' => $order->pickup_status,
            'pickup_status_label' => $this->pickupStatusLabel($order->pickup_status),
            'picked_up_at' => $order->picked_up_at,
            'delivery_confirmed_at' => $order->delivery_confirmed_at,
            'delivery_qr_token' => $order->delivery_qr_token,
            'created_at' => $order->created_at,
            'shipping_address' => $this->formatAddress($order->shipping_address),
            'customer_phone' => $order->user?->phone,
            'items' => $order->orderItems?->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->product_name ?? $item->name ?? 'Product',
                    'quantity' => (int) $item->quantity,
                    'notes' => $item->notes ?? null,
                ];
            })->values()->all() ?? [],
        ];
    }

    protected function pickupStatusLabel(?string $status): string
    {
        $map = [
            'awaiting_pickup' => 'Pending',
            'picked_up' => 'Picked up',
            'delivered' => 'Delivered',
        ];

        $normalized = strtolower((string) $status);
        return $map[$normalized] ?? ucfirst($normalized ?: 'awaiting pickup');
    }

    protected function formatAddress($address): ?array
    {
        if (!$address || !is_array($address)) {
            return null;
        }

        return [
            'line1' => $address['line1'] ?? ($address['address'] ?? null),
            'line2' => $address['line2'] ?? null,
            'city' => $address['city'] ?? null,
            'state' => $address['state'] ?? null,
            'country' => $address['country'] ?? null,
            'instructions' => $address['instructions'] ?? ($address['notes'] ?? null),
        ];
    }

    protected function transformTicket(SalesTicket $ticket): array
    {
        return [
            'id' => $ticket->id,
            'ticket_number' => $ticket->ticket_number,
            'subject' => $ticket->subject,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'created_at' => $ticket->created_at,
            'updated_at' => $ticket->updated_at,
            'comments' => $ticket->comments
                ? $ticket->comments->map(fn ($comment) => $this->transformComment($comment))->values()->all()
                : [],
        ];
    }

    protected function transformComment(SalesTicketComment $comment): array
    {
        return [
            'id' => $comment->id,
            'body' => $comment->body,
            'author_name' => $comment->author_name,
            'author_role' => $comment->author_role,
            'created_at' => $comment->created_at,
            'screenshot_url' => $comment->screenshot_url,
        ];
    }
}

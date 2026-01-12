<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PartnerOffer;
use App\Models\Payment;
use App\Models\PushNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $notifications = collect()
            ->concat($this->orderNotifications($user))
            ->concat($this->paymentNotifications($user))
            ->concat($this->promoNotifications())
            ->concat($this->pushNotifications($user))
            ->sortByDesc('created_at')
            ->values()
            ->take(25);

        return response()->json(['data' => $notifications]);
    }

    public function markRead(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $ids = $request->input('ids');
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['message' => 'No ids provided'], 422);
        }

        PushNotification::where('user_id', $user->id)
            ->whereIn('id', $ids)
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    protected function resolveUser(Request $request)
    {
        return $request->user('sanctum') ?? $request->user() ?? auth()->user();
    }

    protected function orderNotifications($user): Collection
    {
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return $orders->map(function (Order $order) {
            $timestamp = $order->updated_at ?? $order->created_at ?? Carbon::now();
            $status = $order->status ? Str::title(str_replace('_', ' ', $order->status)) : 'Updated';
            $number = $order->order_number ?? (string) $order->id;

            return [
                'id' => "order-{$order->id}-{$timestamp->timestamp}",
                'type' => 'order',
                'title' => "Order #{$number} {$status}",
                'message' => "Your order {$number} is now {$status}.",
                'time_label' => $this->timeLabel($timestamp),
                'is_new' => $timestamp->greaterThan(Carbon::now()->subDays(2)),
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                ],
                'created_at' => $timestamp->toIso8601String(),
            ];
        });
    }

    protected function paymentNotifications($user): Collection
    {
        $payments = Payment::query()
            ->where('user_id', $user->id)
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();

        return $payments->map(function (Payment $payment) {
            $timestamp = $payment->completed_at ?? $payment->processed_at ?? $payment->created_at ?? Carbon::now();
            $status = $payment->status ? Str::title(str_replace('_', ' ', $payment->status)) : 'Updated';
            $amount = number_format((float) ($payment->amount ?? 0), 2);
            $currency = $payment->currency ?? 'RWF';

            return [
                'id' => "payment-{$payment->id}-{$timestamp->timestamp}",
                'type' => 'payment',
                'title' => "{$status} payment of {$currency} {$amount}",
                'message' => 'Payment ' . ($payment->reference_number ?? $payment->id) . " is marked as {$status}.",
                'time_label' => $this->timeLabel($timestamp),
                'is_new' => $timestamp->greaterThan(Carbon::now()->subDays(2)),
                'data' => [
                    'payment_id' => $payment->id,
                    'reference_number' => $payment->reference_number,
                    'status' => $payment->status,
                ],
                'created_at' => $timestamp->toIso8601String(),
            ];
        });
    }

    protected function promoNotifications(): Collection
    {
        if (!class_exists(PartnerOffer::class)) {
            return collect();
        }

        $offers = PartnerOffer::available()
            ->with('partner')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return $offers->map(function (PartnerOffer $offer) {
            $timestamp = $offer->created_at ?? Carbon::now();
            $partner = $offer->partner;
            $partnerName = 'Toonga';
            if ($partner) {
                $partnerName = $partner->business_name ?? $partner->name ?? $partnerName;
            }
            $description = $offer->description ? Str::limit($offer->description, 120) : null;
            $valueText = $offer->value ? number_format((float) $offer->value, 2) : null;
            $subtitle = $description ?? ($valueText ? "Worth RWF {$valueText}" : 'Check it out now');

            return [
                'id' => "promo-{$offer->id}-{$timestamp->timestamp}",
                'type' => 'promo',
                'title' => "New promo from {$partnerName}: {$offer->title}",
                'message' => $subtitle,
                'time_label' => $this->timeLabel($timestamp),
                'is_new' => $timestamp->greaterThan(Carbon::now()->subDays(7)),
                'data' => [
                    'offer_id' => $offer->id,
                    'partner_id' => $offer->partner_id,
                ],
                'created_at' => $timestamp->toIso8601String(),
            ];
        });
    }

    protected function timeLabel(Carbon $timestamp): string
    {
        return $timestamp->diffForHumans();
    }

    protected function pushNotifications($user): Collection
    {
        $role = $user->role ?? 'client';

        $notifications = PushNotification::query()
            ->where(function ($query) use ($user, $role) {
                $query->where('user_id', $user->id)
                    ->orWhere(function ($query) use ($user, $role) {
                        $query->whereNull('user_id')
                            ->where(function ($roleQuery) use ($user, $role) {
                                $roleQuery->whereNull('target_role')
                                    ->orWhere('target_role', 'all')
                                    ->orWhere('target_role', $role)
                                    ->orWhereJsonContains('target_user_ids', $user->id);
                            });
                    });
            })
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return $notifications->map(function (PushNotification $notification) {
            $timestamp = $notification->sent_at ?? $notification->created_at ?? Carbon::now();
            $type = strtolower((string) ($notification->type ?? 'promo'));

            return [
                'id' => $notification->id,
                'type' => $type,
                'title' => $notification->title ?? 'Notification',
                'message' => $notification->body ?? '',
                'time_label' => $this->timeLabel($timestamp),
                'is_new' => $notification->read_at === null,
                'data' => $notification->data ?? [],
                'created_at' => $timestamp->toIso8601String(),
            ];
        });
    }
}

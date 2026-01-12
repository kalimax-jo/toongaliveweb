<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Currency;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketSeat;
use App\Models\UserMomoAccount;
use App\Services\Payments\MomoPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketPurchaseController extends Controller
{
    public function pay(Request $request, Ticket $ticket, MomoPaymentService $paymentService): JsonResponse
    {
        $data = $request->validate([
            'seat_id' => 'required|integer|exists:ticket_seats,id',
            'msisdn' => ['nullable', 'regex:/^(?:\+?2507|07)\d{7,8}$/'],
        ]);

        $seat = TicketSeat::where('ticket_id', $ticket->id)
            ->lockForUpdate()
            ->findOrFail($data['seat_id']);

        if ($seat->is_sold) {
            throw ValidationException::withMessages(['seat' => 'This seat has already been sold.']);
        }
        if ($seat->is_reserved && $seat->reserved_until && $seat->reserved_until->isFuture()) {
            throw ValidationException::withMessages(['seat' => 'This seat is currently reserved. Please refresh and try again.']);
        }

        $vendor = $ticket->reel->vendor ?? $ticket->reel->vendorProfile ?? null;
        if (!$vendor) {
            throw ValidationException::withMessages(['seat' => 'Unable to determine the vendor for this ticket.']);
        }

        $msisdn = $data['msisdn'] ?? null;
        $user = $request->user();
        if (!$user) {
            throw ValidationException::withMessages(['auth' => 'Please log in to continue.']);
        }

        if (!$msisdn) {
            $defaultAccount = UserMomoAccount::where('user_id', $user->id)
                ->where('is_default', true)
                ->first()
                ?? UserMomoAccount::where('user_id', $user->id)->latest('id')->first();
            $msisdn = $defaultAccount?->phone;
        }

        if (!$msisdn) {
            throw ValidationException::withMessages(['msisdn' => 'A mobile money number is required to process the payment.']);
        }

        $seatPrice = (float) ($seat->seat_price ?? $ticket->price ?? 0);
        $currency = Currency::getDefault() ?? Currency::query()->first();
        if (!$currency) {
            Log::error('tickets.pay.currency_missing');
            abort(500, 'Currency configuration missing.');
        }

        $orderRewardType = $vendor->reward_type ?? 'none';
        $commissionRate = $vendor->commission_rate ?? Setting::get('default_commission_rate', 10);

        DB::beginTransaction();
        try {
            $orderData = [
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'category_id' => $vendor->category_id ?? Category::query()->value('id'),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'subtotal' => $seatPrice,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $seatPrice,
                'status' => 'pending',
                'payment_status' => 'pending',
            ];

            if (Schema::hasColumn('orders', 'commission_rate')) {
                $orderData['commission_rate'] = $commissionRate;
            }
            if (Schema::hasColumn('orders', 'commission_amount')) {
                $orderData['commission_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'vendor_amount')) {
                $orderData['vendor_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'toonga_amount')) {
                $orderData['toonga_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'reward_type')) {
                $orderData['reward_type'] = $orderRewardType;
            }
            if (Schema::hasColumn('orders', 'reward_amount')) {
                $orderData['reward_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'cashback_amount')) {
                $orderData['cashback_amount'] = 0;
            }
            if (Schema::hasColumn('orders', 'currency_id')) {
                $orderData['currency_id'] = $currency->id;
            }
            if (Schema::hasColumn('orders', 'payment_method')) {
                $orderData['payment_method'] = 'mobile_money';
            }
            if (Schema::hasColumn('orders', 'payment_transaction_id')) {
                $orderData['payment_transaction_id'] = null;
            }
            if (Schema::hasColumn('orders', 'payment_reference')) {
                $orderData['payment_reference'] = null;
            }
            if (Schema::hasColumn('orders', 'billing_address')) {
                $orderData['billing_address'] = [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                ];
            }
            if (Schema::hasColumn('orders', 'shipping_address')) {
                $orderData['shipping_address'] = [
                    'name' => $user->name,
                    'phone' => $user->phone,
                ];
            }

            $order = Order::create($orderData);

            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => null,
                'ticket_id' => $ticket->id,
                'ticket_seat_id' => $seat->id,
                'product_name' => $ticket->ticket_name,
                'product_sku' => $seat->seat_label,
                'price' => $seatPrice,
                'quantity' => 1,
                'total' => $seatPrice,
            ]);

            $seat->update([
                'order_item_id' => $orderItem->id,
                'is_reserved' => false,
                'is_sold' => true,
                'reserved_until' => null,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('tickets.pay.order_failed', ['message' => $e->getMessage()]);
            abort(500, 'Unable to create order. Please try again later.');
        }

        try {
            $payment = $paymentService->initiatePayment($order->fresh(['vendor']), $msisdn);
        } catch (\Throwable $e) {
            Log::error('tickets.pay.payment_failed', ['message' => $e->getMessage(), 'order_id' => $order->id ?? null]);
            $order->delete();
            throw ValidationException::withMessages(['payment' => 'Failed to initiate payment: ' . $e->getMessage()]);
        }

        $request->session()->put('ticket_pending_order_id', $order->id);
        $request->session()->put('ticket_pending_payment_id', $payment->id);

        return response()->json([
            'message' => 'Payment request sent. Approve the prompt on your phone.',
            'payment_id' => $payment->id,
            'order_id' => $order->id,
            'status_url' => route('checkout.payment-status', $payment),
        ], 202);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Currency;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\TicketSeat;
use App\Models\User;
use App\Services\Payments\MomoPaymentService;
use App\Services\DeliveryAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Entry point triggered from cart page. Redirects based on auth state.
    public function start(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('checkout.index');
        }

        // Remember intended URL so Laravel sends the user back here after login
        $request->session()->put('url.intended', route('checkout.index'));
        return redirect()->route('login');
    }

    // Protected checkout page
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', ['items' => [], 'total' => 0]);
        $user = $request->user();

        return view('checkout.index', [
            'cart' => $cart,
            'user' => $user,
        ]);
    }

    public function pay(Request $request, MomoPaymentService $paymentService, DeliveryAssignmentService $deliveryService): JsonResponse
    {
        $data = $request->validate([
            'msisdn' => ['required', 'regex:/^(?:\+?2507\d{8}|07\d{8}|7\d{8})$/'],
            'delivery_requested' => ['nullable', 'boolean'],
            'delivery_request_note' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = $this->getCart($request);
        $cartItems = collect($cart['items'] ?? []);
        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty. Add products before attempting payment.',
            ]);
        }

        $vendorIds = $cartItems->pluck('vendor_id')->filter()->unique();
        if ($vendorIds->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Unable to resolve vendor for the items in your cart.',
            ]);
        }
        if ($vendorIds->count() > 1) {
            throw ValidationException::withMessages([
                'cart' => 'Please checkout items from a single vendor at a time.',
            ]);
        }

        $vendor = User::find($vendorIds->first());
        if (!$vendor) {
            throw ValidationException::withMessages([
                'cart' => 'Vendor information is missing for this order.',
            ]);
        }

        $productItems = $cartItems->filter(fn ($item) => ($item['type'] ?? 'product') === 'product');
        $ticketItems = $cartItems->filter(fn ($item) => ($item['type'] ?? null) === 'ticket');

        $productIds = $productItems->pluck('product_id')->filter()->values()->all();
        $ticketSeatIds = $ticketItems->pluck('seat_id')->filter()->values()->all();

        $products = collect();
        if (!empty($productIds)) {
            $products = Product::with('vendor')->whereIn('id', $productIds)->get()->keyBy('id');
            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'cart' => 'One or more items in your cart are no longer available.',
                ]);
            }
        }

        $ticketSeats = collect();
        if (!empty($ticketSeatIds)) {
            $ticketSeats = TicketSeat::with(['ticket.reel', 'ticket.reel.vendor', 'ticket.reel.vendorProfile'])
                ->whereIn('id', $ticketSeatIds)
                ->get()
                ->keyBy('id');

            if ($ticketSeats->count() !== count($ticketSeatIds)) {
                throw ValidationException::withMessages([
                    'cart' => 'One or more selected seats are no longer available.',
                ]);
            }
        }

        foreach ($ticketItems as $item) {
            $seat = $ticketSeats->get($item['seat_id']);
            if (!$seat) {
                throw ValidationException::withMessages([
                    'cart' => 'Selected seat is no longer available.',
                ]);
            }
            if ($seat->is_sold) {
                throw ValidationException::withMessages([
                    'cart' => 'Selected seat has already been sold.',
                ]);
            }
            if ($seat->is_reserved && $seat->reserved_until && $seat->reserved_until->isFuture()) {
                throw ValidationException::withMessages([
                    'cart' => 'Selected seat is currently reserved. Please try again shortly.',
                ]);
            }
            $seatVendorId = $seat->ticket->reel->vendor_id
                ?? $seat->ticket->reel->vendor?->id
                ?? $seat->ticket->reel->vendorProfile?->id;
            if (!$seatVendorId || $seatVendorId !== $vendor->id) {
                throw ValidationException::withMessages([
                    'cart' => 'Seat vendor mismatch. Please contact support.',
                ]);
            }
        }

        $hasCashbackProducts = $products->contains(fn ($product) => (bool) $product->can_have_cashback);
        $hasMilesProducts = $products->contains(fn ($product) => (bool) $product->can_have_miles);
        $orderRewardType = $vendor->reward_type ?? 'none';
        if ($hasCashbackProducts) {
            $orderRewardType = 'cashback';
        } elseif ($hasMilesProducts) {
            $orderRewardType = 'miles';
        }

        $currency = Currency::getDefault() ?? Currency::query()->first();
        if (!$currency) {
            Log::error('checkout.currency_missing');
            abort(500, 'Currency configuration missing. Please contact support.');
        }

        $user = $request->user();
        $orderSubtotal = $cartItems->reduce(function ($carry, $item) {
            return $carry + ((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1));
        }, 0.0);

        DB::beginTransaction();
        try {
            $orderData = [
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'category_id' => $products->first()?->category_id ?? $vendor->category_id ?? Category::query()->value('id'),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'subtotal' => $orderSubtotal,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $orderSubtotal,
                'status' => 'pending',
                'payment_status' => 'pending',
            ];

            $commissionRate = $vendor->commission_rate ?? Setting::get('default_commission_rate', 10);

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
            if (Schema::hasColumn('orders', 'currency_id') && $currency) {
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
            if (Schema::hasColumn('orders', 'notes')) {
                $orderData['notes'] = null;
            }

            $order = Order::create($orderData);

            foreach ($productItems as $item) {
                $product = $products->get($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? null,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            foreach ($ticketItems as $item) {
                $seat = $ticketSeats->get($item['seat_id']);
                $ticket = $seat->ticket;
                $seatPrice = (float) ($seat->seat_price ?? $ticket->price ?? 0);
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
            }

            DB::commit();
            $request->session()->forget('cart');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('checkout.order_creation_failed', ['message' => $e->getMessage()]);
            abort(500, 'Unable to create order. Please try again later.');
        }

        try {
            $payment = $paymentService->initiatePayment($order->fresh(['vendor']), $data['msisdn']);
        } catch (\Throwable $e) {
            Log::error('checkout.payment_initiation_failed', [
                'order_id' => $order->id,
                'message' => $e->getMessage(),
            ]);

            $order->delete();

            throw ValidationException::withMessages([
                'payment' => 'Failed to initiate MoMo payment: ' . $e->getMessage(),
            ]);
        }

        $request->session()->put('checkout.pending_order_id', $order->id);
        $request->session()->put('checkout.pending_payment_id', $payment->id);

        $simulated = $paymentService->simulateSuccessfulPayment($payment);
        if ($simulated) {
            $payment->refresh();
            $order->refresh();
        }

        if (!empty($data['delivery_requested'])) {
            $deliveryService->requestDelivery(
                $order->fresh(),
                $user->id,
                $data['delivery_request_note'] ?? null,
                true
            );
        }

        return response()->json([
            'message' => 'Request to pay sent. Approve the prompt on your MTN phone to continue.',
            'payment_id' => $payment->id,
            'order_id' => $order->id,
            'status' => $payment->status,
            'status_url' => route('checkout.payment-status', $payment),
        ], 202);
    }

    public function paymentStatus(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(404);
        }

        $payment->loadMissing('order');

        return response()->json([
            'status' => $payment->status,
            'failure_reason' => $payment->failure_reason,
            'order_status' => $payment->order?->payment_status,
        ]);
    }

    private function getCart(Request $request): array
    {
        $cart = $request->session()->get('cart');
        if (!is_array($cart)) {
            return ['items' => [], 'total' => 0.0];
        }
        $items = $cart['items'] ?? [];
        if (!is_array($items)) {
            $items = [];
        }
        $cart['items'] = $items;
        $cart['total'] = $this->calculateCartTotal($items);
        return $cart;
    }

    private function calculateCartTotal(array $items): float
    {
        return round(collect($items)->reduce(function ($carry, $item) {
            return $carry + ((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0));
        }, 0.0), 2);
    }
}

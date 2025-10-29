<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Currency;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Services\Payments\MomoPaymentService;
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

    public function pay(Request $request, MomoPaymentService $paymentService): JsonResponse
    {
        $data = $request->validate([
            'msisdn' => ['required', 'regex:/^(?:\+?2507|07)\d{7,8}$/'],
        ]);

        $cart = $this->getCart($request);
        if (empty($cart['items'])) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty. Add products before attempting payment.',
            ]);
        }

        $productIds = array_keys($cart['items']);
        $products = Product::with('vendor')->whereIn('id', $productIds)->get()->keyBy('id');
        if ($products->count() !== count($productIds)) {
            throw ValidationException::withMessages([
                'cart' => 'One or more items in your cart are no longer available.',
            ]);
        }

        $vendorIds = $products->pluck('vendor_id')->unique();
        if ($vendorIds->count() > 1) {
            throw ValidationException::withMessages([
                'cart' => 'Please checkout items from a single vendor at a time.',
            ]);
        }

        $vendor = $products->first()->vendor;
        if (!$vendor) {
            throw ValidationException::withMessages([
                'cart' => 'Vendor information is missing for this order.',
            ]);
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
        $subtotal = $this->calculateCartTotal($cart['items']);

        DB::beginTransaction();
        try {
            $orderData = [
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'category_id' => $products->first()->category_id ?? $vendor->category_id ?? Category::query()->value('id'),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $subtotal,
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

            foreach ($cart['items'] as $item) {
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

            DB::commit();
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

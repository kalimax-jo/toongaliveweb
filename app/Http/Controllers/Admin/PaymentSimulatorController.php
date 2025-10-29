<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessCashbackPayout;
use App\Jobs\ProcessVendorPayout;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Payments\MomoPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PaymentSimulatorController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('vendor')
            ->select([
                'id',
                'vendor_id',
                'category_id',
                'name',
                'price',
                'sku',
                'can_have_cashback',
                'cashback_percentage',
                'can_have_miles',
                'commission_rate',
            ])
            ->orderBy('vendor_id')
            ->orderBy('name')
            ->limit(150)
            ->get();

        $customers = User::orderBy('created_at', 'desc')
            ->limit(50)
            ->get(['id', 'name', 'email']);

        return view('admin.payments.momo-simulator', [
            'products' => $products,
            'customers' => $customers,
            'result' => $request->session()->get('simulation_result'),
            'simulationEnabled' => config('services.momo.simulate_success'),
        ]);
    }

    public function simulate(Request $request, MomoPaymentService $paymentService)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'msisdn' => ['required', 'regex:/^(?:\+?2507|07)\d{7,8}$/'],
            'customer_id' => ['nullable', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::with('vendor')->findOrFail($data['product_id']);

        if (!$product->vendor) {
            return back()->withErrors([
                'product_id' => 'Selected product does not have a vendor assigned.',
            ])->withInput();
        }

        $customer = $data['customer_id']
            ? User::find($data['customer_id'])
            : $request->user();

        if (!$customer) {
            return back()->withErrors([
                'customer_id' => 'Unable to resolve customer. Select an existing user or ensure you are logged in.',
            ])->withInput();
        }

        try {
            $result = DB::transaction(function () use ($product, $customer, $data, $paymentService) {
                $lineTotal = round((float) $product->price * $data['quantity'], 2);

                $commissionRate = $product->commission_rate ?? ($product->vendor->commission_rate ?? Setting::get('default_commission_rate', 0));

                $orderData = [
                    'user_id' => $customer->id,
                    'vendor_id' => $product->vendor_id,
                    'category_id' => $product->category_id,
                    'order_number' => 'SIM-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                    'subtotal' => $lineTotal,
                    'tax_amount' => 0,
                    'shipping_amount' => 0,
                    'discount_amount' => 0,
                    'total_amount' => $lineTotal,
                    'commission_rate' => $commissionRate,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_method' => 'mobile_money',
                    'reward_type' => $product->can_have_miles ? 'miles' : ($product->can_have_cashback ? 'cashback' : 'none'),
                    'reward_amount' => 0,
                    'cashback_amount' => 0,
                    'notes' => $data['note'] ?? null,
                ];

                if (Schema::hasColumn('orders', 'commission_amount')) {
                    $orderData['commission_amount'] = 0;
                }
                if (Schema::hasColumn('orders', 'vendor_amount')) {
                    $orderData['vendor_amount'] = 0;
                }
                if (Schema::hasColumn('orders', 'toonga_amount')) {
                    $orderData['toonga_amount'] = 0;
                }
                if (Schema::hasColumn('orders', 'billing_address')) {
                    $orderData['billing_address'] = [
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'phone' => $customer->phone,
                    ];
                }
                if (Schema::hasColumn('orders', 'shipping_address')) {
                    $orderData['shipping_address'] = [
                        'name' => $customer->name,
                        'phone' => $customer->phone,
                    ];
                }

                $order = Order::create($orderData);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $data['quantity'],
                    'total' => $lineTotal,
                ]);

                $payment = $this->createSimulatedPayment($order, $data['msisdn'], $product->price * $data['quantity']);

                if (!$paymentService->simulateSuccessfulPayment($payment, [
                    'simulation_origin' => 'admin_simulator',
                    'note' => $data['note'] ?? null,
                ])) {
                    throw new \RuntimeException('MoMo simulation mode is disabled. Set MOMO_SIMULATE_SUCCESS=true in your .env for local testing.');
                }

                $order->refresh();
                $payment->refresh();

                $vendorPayment = Payment::where('order_id', $order->id)
                    ->where('payment_type', Payment::TYPE_VENDOR_SHARE)
                    ->latest()
                    ->first();

                $cashbackPayment = Payment::where('order_id', $order->id)
                    ->where('payment_type', Payment::TYPE_CASHBACK)
                    ->where('currency', $payment->currency)
                    ->latest()
                    ->first();

                $milesPayment = Payment::where('order_id', $order->id)
                    ->where('payment_type', Payment::TYPE_CASHBACK)
                    ->where('currency', 'MILES')
                    ->latest()
                    ->first();

                if (config('services.momo.simulate_success', false) && !app()->environment('production')) {
                    if ($vendorPayment && $vendorPayment->status === Payment::STATUS_PENDING) {
                        ProcessVendorPayout::dispatchSync($vendorPayment->id);
                        $vendorPayment->refresh();
                    }

                    if ($cashbackPayment && $cashbackPayment->status === Payment::STATUS_PENDING) {
                        ProcessCashbackPayout::dispatchSync($cashbackPayment->id);
                        $cashbackPayment->refresh();
                    }

                    $order->refresh();
                    $payment->refresh();
                }

                return [
                    'order' => $order->only([
                        'id',
                        'order_number',
                        'total_amount',
                        'commission_amount',
                        'vendor_amount',
                        'toonga_amount',
                        'cashback_amount',
                        'reward_amount',
                        'reward_type',
                        'payment_status',
                    ]),
                    'payment' => $payment->only([
                        'id',
                        'reference_number',
                        'external_reference',
                        'status',
                        'amount',
                        'currency',
                        'metadata',
                    ]),
                    'vendor_payment' => $vendorPayment?->only(['id', 'status', 'amount', 'metadata']),
                    'cashback_payment' => $cashbackPayment?->only(['id', 'status', 'amount', 'currency']),
                    'miles_payment' => $milesPayment?->only(['id', 'status', 'amount', 'currency']),
                ];
            });

            return redirect()
                ->route('admin.momo-simulator')
                ->with('simulation_result', [
                    'success' => true,
                    'data' => $result,
                    'message' => 'Simulation completed. Review the breakdown below.',
                ]);
        } catch (\Throwable $exception) {
            Log::error('admin.momo_simulator_failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return back()->withErrors([
                'simulation' => $exception->getMessage(),
            ])->withInput();
        }
    }

    protected function createSimulatedPayment(Order $order, string $msisdn, float $amount): Payment
    {
        return DB::transaction(function () use ($order, $msisdn, $amount) {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_ORDER,
                'user_id' => $order->user_id,
                'vendor_id' => $order->vendor_id,
                'order_id' => $order->id,
                'amount' => $amount,
                'currency' => config('services.momo.currency', 'EUR'),
                'status' => Payment::STATUS_PENDING,
                'payment_method' => Payment::METHOD_MOBILE_MONEY,
                'description' => "Simulated payment for {$order->order_number}",
                'reference_number' => 'TMP-' . Str::uuid(),
                'metadata' => [
                    'payer_msisdn' => $this->maskPhone($msisdn),
                    'simulation' => true,
                ],
            ]);

            $payment->update([
                'reference_number' => $payment->generateReferenceNumber(),
            ]);

            $transaction = $payment->transactions()->create([
                'transaction_type' => PaymentTransaction::TYPE_CREDIT,
                'amount' => $amount,
                'currency' => $payment->currency,
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Simulated Request To Pay',
                'transaction_data' => [
                    'order_id' => $order->id,
                    'payer_msisdn' => $this->maskPhone($msisdn),
                    'simulation' => true,
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);

            $transaction->update([
                'reference_number' => $transaction->generateReferenceNumber(),
            ]);

            $externalReference = 'SIM-' . Str::uuid();

            $payment->markAsProcessing();
            $payment->update([
                'external_reference' => $externalReference,
            ]);

            $transaction->update([
                'external_transaction_id' => $externalReference,
            ]);

            return $payment;
        });
    }

    protected function maskPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? $phone;
        if (strlen($digits) <= 4) {
            return str_repeat('*', strlen($digits));
        }

        return str_repeat('*', strlen($digits) - 4) . substr($digits, -4);
    }
}

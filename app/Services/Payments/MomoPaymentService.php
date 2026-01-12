<?php

namespace App\Services\Payments;

use App\Jobs\ProcessCashbackPayout;
use App\Jobs\ProcessVendorPayout;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\PaymentAuditLog;
use App\Models\Setting;
use App\Services\MilesService;
use App\Services\Momo\CollectionClient;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class MomoPaymentService
{
    public function __construct(
        private readonly CollectionClient $collectionClient,
    ) {
    }

    /**
     * Initiate a Request-to-Pay for the given order and payer number.
     */
    public function initiatePayment(Order $order, string $payerMsisdn): Payment
    {
        if ($order->isPaid()) {
            throw new \RuntimeException('Order is already paid.');
        }

        return DB::transaction(function () use ($order, $payerMsisdn) {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_ORDER,
                'user_id' => $order->user_id,
                'vendor_id' => $order->vendor_id,
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'currency' => config('services.momo.currency', 'RWF'),
                'status' => Payment::STATUS_PENDING,
                'payment_method' => Payment::METHOD_MOBILE_MONEY,
                'description' => "Order {$order->order_number} via MTN MoMo",
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $payment->update([
                'reference_number' => $payment->generateReferenceNumber(),
            ]);

            $transaction = $payment->transactions()->create([
                'transaction_type' => PaymentTransaction::TYPE_CREDIT,
                'amount' => $order->total_amount,
                'currency' => config('services.momo.currency', 'RWF'),
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Request To Pay initiated',
                'transaction_data' => [
                    'order_id' => $order->id,
                    'payer_msisdn' => $this->maskPhone($payerMsisdn),
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $transaction->update([
                'reference_number' => $transaction->generateReferenceNumber(),
            ]);

            $payload = [
                'amount' => number_format($order->total_amount, 2, '.', ''),
                'currency' => config('services.momo.currency', 'RWF'),
                'externalId' => 'ORDER-' . $order->id,
                'payer' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => $this->sanitizePhone($payerMsisdn),
                ],
                'payerMessage' => 'Order payment via Toonga',
                'payeeNote' => 'Toonga Marketplace',
            ];

            try {
                $response = $this->collectionClient->requestToPay($payload);
                $payment->markAsProcessing();
                $payment->update([
                    'external_reference' => $response['reference_id'],
                    'metadata' => [
                        'payer_msisdn' => $this->maskPhone($payerMsisdn),
                    ],
                ]);

                $transaction->update([
                    'external_transaction_id' => $response['reference_id'],
                ]);
            } catch (Throwable $exception) {
                Log::error('momo.request_to_pay_failed', [
                    'order_id' => $order->id,
                    'message' => $exception->getMessage(),
                ]);

                $payment->markAsFailed($exception->getMessage());
                $transaction->update([
                    'status' => PaymentTransaction::STATUS_FAILED,
                    'failure_reason' => $exception->getMessage(),
                ]);

                throw $exception;
            }

            return $payment;
        });
    }

    /**
     * Handle MTN callback payload.
     */
    public function handleCallback(array $data): void
    {
        $referenceId = $data['referenceId'] ?? $data['reference_id'] ?? null;
        $externalId = $data['externalId'] ?? $data['external_id'] ?? null;
        $status = strtoupper($data['status'] ?? '');

        if (!$referenceId || !$externalId) {
            Log::warning('momo.callback_missing_identifiers', ['payload' => $data]);
            return;
        }

        $payment = Payment::where('external_reference', $referenceId)->first();
        if (!$payment) {
            Log::warning('momo.callback_payment_not_found', [
                'reference_id' => $referenceId,
                'payload' => $data,
            ]);
            return;
        }

        $shouldSimulate = $this->shouldSimulateSuccess();
        if ($status === 'SUCCESSFUL' || ($status === 'PENDING' && $shouldSimulate)) {
            if ($status !== 'SUCCESSFUL') {
                $data['simulation_mode'] = true;
                $data['simulated_from_status'] = $status;
                $data['status'] = 'SUCCESSFUL';
            }
            if ($payment->order_id) {
                $this->completeOrderPayment($payment, $data);
            } else {
                $this->completeDirectPayment($payment, $data);
            }
        } elseif (in_array($status, ['FAILED', 'REJECTED'], true)) {
            $this->failOrderPayment($payment, $data['reason'] ?? 'Payment failed');
        } else {
            Log::info('momo.callback_status_ignored', [
                'status' => $status,
                'payment_id' => $payment->id,
            ]);
        }
    }

    protected function completeOrderPayment(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $order = Order::with(['orderItems.product', 'vendor', 'user'])
                ->lockForUpdate()
                ->find($payment->order_id);

            if (!$order) {
                Log::warning('momo.callback_order_missing', ['payment_id' => $payment->id]);
                return;
            }

            $commissionRate = $this->resolveCommissionRate($order);
            $grossCommission = round(($commissionRate / 100) * (float) $payment->amount, 2);
            $vendorShare = round((float) $payment->amount - $grossCommission, 2);
            if ($vendorShare < 0) {
                $vendorShare = 0;
            }
            $orderItems = $order?->orderItems ?? collect();
            $defaultCashback = (float) Setting::get('default_cashback_percentage', 0);
            $cashbackTotal = 0.0;
            $cashbackBreakdown = [];
            // Global miles calculation: miles = floor(order_total / miles_conversion_rate)
            // Prefer order->total_amount to avoid any discrepancy with payment amount
            $milesTotal = $this->calculateMiles((float) ($order->total_amount ?? $payment->amount));

            foreach ($orderItems as $item) {
                $lineTotal = (float) ($item->total ?? (($item->price ?? 0) * ($item->quantity ?? 1)));
                $product = $item->product;

                if ($product) {
                    $canHaveCashback = (bool) $product->getAttribute('can_have_cashback');
                    $cashbackPct = $product->getAttribute('cashback_percentage');
                    if ($cashbackPct === null) {
                        $cashbackPct = $defaultCashback;
                    }

                    if ($canHaveCashback && $cashbackPct > 0) {
                        $lineCashback = round($lineTotal * ($cashbackPct / 100), 2);
                        $cashbackTotal += $lineCashback;
                        $cashbackBreakdown[] = [
                            'order_item_id' => $item->id,
                            'product_id' => $product->id,
                            'cashback_percentage' => $cashbackPct,
                            'cashback_amount' => $lineCashback,
                        ];
                    }

                    // Miles are no longer computed per line; they follow the global
                    // conversion rule based on total amount paid.
                }
            }

            if ($orderItems->isEmpty()) {
                if ($defaultCashback > 0 && ($order?->reward_type === 'cashback' || $order?->vendor?->reward_type === 'cashback')) {
                    $cashbackTotal = round((float) $payment->amount * ($defaultCashback / 100), 2);
                    $cashbackBreakdown[] = [
                        'order_item_id' => null,
                        'product_id' => null,
                        'cashback_percentage' => $defaultCashback,
                        'cashback_amount' => $cashbackTotal,
                    ];
                }
            }


            if ($cashbackTotal > $grossCommission) {
                $cashbackTotal = $grossCommission;
            }
            $cashbackTotal = round($cashbackTotal, 2);
            $toongaNet = round($grossCommission - $cashbackTotal, 2);
            if ($toongaNet < 0) {
                $toongaNet = 0;
            }

            $milesEarned = (int) floor($milesTotal);
            if ($milesEarned < 0) {
                $milesEarned = 0;
            }

            $statusBefore = $payment->status;
            $payment->markAsCompleted();
            $transaction = $payment->transactions()
                ->where('external_transaction_id', $payment->external_reference)
                ->lockForUpdate()
                ->first();

            if ($transaction) {
                $transaction->update([
                    'status' => PaymentTransaction::STATUS_COMPLETED,
                    'processed_at' => now(),
                    'transaction_data' => array_merge(
                        $transaction->transaction_data ?? [],
                        [
                            'callback' => $data,
                            'financialTransactionId' => $data['financialTransactionId'] ?? null,
                        ]
                    ),
                ]);
            }

            $this->recordPaymentAudit($payment->fresh(), 'payment_completed', $statusBefore, $payment->status, [
                'vendor_share' => $vendorShare,
                'commission_amount' => $grossCommission,
                'cashback_total' => $cashbackTotal,
                'miles_earned' => $milesEarned,
            ]);

            $rewardType = 'none';
            if ($milesEarned > 0) {
                $rewardType = 'miles';
            } elseif ($cashbackTotal > 0) {
                $rewardType = 'cashback';
            }

            $order->update([
                'payment_status' => 'paid',
                'commission_amount' => $grossCommission,
                'vendor_amount' => $vendorShare,
                'toonga_amount' => $toongaNet,
                'reward_amount' => $milesEarned,
                'cashback_amount' => $cashbackTotal,
                'reward_type' => $rewardType,
                'payment_method' => Payment::METHOD_MOBILE_MONEY,
                'payment_transaction_id' => $payment->external_reference,
            ]);

            $existingMetadata = $payment->metadata;
            if (!is_array($existingMetadata)) {
                $existingMetadata = [];
            }
            $payment->update([
                'metadata' => array_merge($existingMetadata, [
                    'commission_amount' => $grossCommission,
                    'commission_rate' => $commissionRate,
                    'vendor_amount' => $vendorShare,
                    'toonga_amount_net' => $toongaNet,
                    'cashback_amount' => $cashbackTotal,
                    'cashback_breakdown' => $cashbackBreakdown,
                    'reward_miles' => $milesEarned,
                ]),
            ]);

            if ($vendorShare > 0) {
                $vendorPayment = Payment::create([
                    'payment_type' => Payment::TYPE_VENDOR_SHARE,
                    'order_id' => $order->id,
                    'vendor_id' => $order->vendor_id,
                    'amount' => $vendorShare,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_PENDING,
                    'description' => "Vendor payout for order {$order->order_number}",
                    'metadata' => [
                        'source_payment_id' => $payment->id,
                        'commission_rate' => $commissionRate,
                        'cashback_amount' => $cashbackTotal,
                    ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $vendorPayment->update([
                    'reference_number' => $vendorPayment->generateReferenceNumber(),
                ]);

                ProcessVendorPayout::dispatch($vendorPayment->id)->onQueue('payments');
            }

            if ($cashbackTotal > 0 && $order->user_id) {
                $cashbackPayment = Payment::create([
                    'payment_type' => Payment::TYPE_CASHBACK,
                    'user_id' => $order->user_id,
                    'order_id' => $order->id,
                    'amount' => $cashbackTotal,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_PENDING,
                    'description' => "Cashback reward for order {$order->order_number}",
                    'metadata' => [
                        'source_payment_id' => $payment->id,
                        'commission_rate' => $commissionRate,
                        'cashback_breakdown' => $cashbackBreakdown,
                    ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $cashbackPayment->update([
                    'reference_number' => $cashbackPayment->generateReferenceNumber(),
                ]);

                ProcessCashbackPayout::dispatch($cashbackPayment->id)->onQueue('payments');
            }

            if ($toongaNet > 0) {
                $commissionPayment = Payment::create([
                    'payment_type' => Payment::TYPE_COMMISSION,
                    'order_id' => $order->id,
                    'amount' => $toongaNet,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_COMPLETED,
                    'description' => "Toonga commission for order {$order->order_number}",
                    'metadata' => [
                        'source_payment_id' => $payment->id,
                        'gross_commission' => $grossCommission,
                        'commission_rate' => $commissionRate,
                        'cashback_amount' => $cashbackTotal,
                        'vendor_amount' => $vendorShare,
                    ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $commissionPayment->update([
                    'reference_number' => $commissionPayment->generateReferenceNumber(),
                ]);
            }

            if ($milesEarned > 0 && $order->user_id) {
                try {
                    /** @var MilesService $milesService */
                    $milesService = app(MilesService::class);
                    $alreadyCredited = Payment::query()
                        ->where('order_id', $order->id)
                        ->where('user_id', $order->user_id)
                        ->where('payment_type', Payment::TYPE_CASHBACK)
                        ->where('currency', 'MILES')
                        ->exists();

                    if ($alreadyCredited) {
                        Log::info('miles.already_credited', [
                            'order_id' => $order->id,
                            'user_id' => $order->user_id,
                        ]);
                        return;
                    }

                    $added = $milesService->addMiles(
                        $order->user_id,
                        $milesEarned,
                        "Miles reward for order {$order->order_number}",
                        'order',
                        $order->id
                    );

                    if ($added) {
                        $milesPayment = Payment::create([
                            'payment_type' => Payment::TYPE_CASHBACK,
                            'user_id' => $order->user_id,
                            'order_id' => $order->id,
                            'amount' => $milesEarned,
                            'currency' => 'MILES',
                            'status' => Payment::STATUS_COMPLETED,
                            'description' => "Miles reward for order {$order->order_number}",
                            'metadata' => [
                                'source_payment_id' => $payment->id,
                                'amount_paid' => $payment->amount,
                                'reward_miles' => $milesEarned,
                            ],
                            'reference_number' => 'TMP-' . Str::uuid(),
                        ]);
                        $milesPayment->update([
                            'reference_number' => $milesPayment->generateReferenceNumber(),
                        ]);
                    } else {
                        Log::error('miles.credit_failed', [
                            'order_id' => $order->id,
                            'user_id' => $order->user_id,
                            'miles' => $milesEarned,
                        ]);
                    }
                } catch (\Throwable $e) {
                    Log::error('miles.credit_exception', [
                        'order_id' => $order->id,
                        'user_id' => $order->user_id,
                        'miles' => $milesEarned,
                        'message' => $e->getMessage(),
                    ]);
                }
            }

            $orderId = $order->id;
            DB::afterCommit(function () use ($orderId) {
                try {
                    app(InvoiceService::class)->ensureGeneratedForOrderId($orderId);
                } catch (\Throwable $e) {
                    Log::error('invoice.after_payment_failed', [
                        'order_id' => $orderId,
                        'message' => $e->getMessage(),
                    ]);
                }
            });
        });
    }

    /**
     * Complete a direct payment (no order attached):
     * - mark main payment completed
     * - derive commission and vendor share from vendor/default settings
     * - create vendor_share (pending) and commission (completed) payments
     * - credit miles to the user
     */
    protected function completeDirectPayment(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $vendor = $payment->vendor()->lockForUpdate()->first();
            $user = $payment->user;

            $commissionRate = (float) ($vendor?->commission_rate ?? Setting::get('default_commission_rate', 10));
            $grossCommission = round(((float)$payment->amount) * ($commissionRate / 100), 2);
            $vendorShare = max(0.0, round(((float)$payment->amount) - $grossCommission, 2));

            // Mark main payment completed
            $payment->markAsCompleted();

            $transaction = $payment->transactions()
                ->where('external_transaction_id', $payment->external_reference)
                ->lockForUpdate()
                ->first();
            if ($transaction) {
                $transaction->update([
                    'status' => PaymentTransaction::STATUS_COMPLETED,
                    'processed_at' => now(),
                    'transaction_data' => array_merge($transaction->transaction_data ?? [], [
                        'callback' => $data,
                        'financialTransactionId' => $data['financialTransactionId'] ?? null,
                    ]),
                ]);
            }

            // Persist computed amounts on metadata for traceability
            $existing = $payment->metadata;
            if (!is_array($existing)) { $existing = []; }
            $payment->update([
                'metadata' => array_merge($existing, [
                    'commission_amount' => $grossCommission,
                    'commission_rate' => $commissionRate,
                    'vendor_amount' => $vendorShare,
                    'direct' => true,
                ]),
            ]);

            // Create vendor share (pending) for disbursement
            if ($vendorShare > 0 && $vendor) {
                $vendorPayment = Payment::create([
                    'payment_type' => Payment::TYPE_VENDOR_SHARE,
                    'vendor_id' => $vendor->id,
                    'amount' => $vendorShare,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_PENDING,
                    'description' => 'Vendor payout for direct payment',
                    'metadata' => [
                        'source_payment_id' => $payment->id,
                        'commission_rate' => $commissionRate,
                    ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $vendorPayment->update(['reference_number' => $vendorPayment->generateReferenceNumber()]);

                ProcessVendorPayout::dispatch($vendorPayment->id)->onQueue('payments');
            }

            // Commission to Toonga (completed)
            if ($grossCommission > 0) {
                $commissionPayment = Payment::create([
                    'payment_type' => Payment::TYPE_COMMISSION,
                    'amount' => $grossCommission,
                    'currency' => $payment->currency,
                    'status' => Payment::STATUS_COMPLETED,
                    'description' => 'Toonga commission for direct payment',
                    'metadata' => [ 'source_payment_id' => $payment->id ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $commissionPayment->update(['reference_number' => $commissionPayment->generateReferenceNumber()]);
            }

            // Credit miles to the user
            if ($user) {
                try {
                    $rate = (float) Setting::get('miles_conversion_rate', Setting::get('miles_to_currency_rate', 1000));
                    $miles = $rate > 0 ? (int) floor(((float)$payment->amount) / $rate) : 0;
                    if ($miles > 0) {
                        $svc = app(\App\Services\MilesService::class);
                        $svc->addMiles($user->id, $miles, 'Miles for Toonga direct payment', 'toonga_pay', $payment->id);
                    }
                } catch (\Throwable $e) {
                    Log::error('miles.direct_credit_failed', ['payment_id' => $payment->id, 'message' => $e->getMessage()]);
                }
            }
        });
    }

    protected function failOrderPayment(Payment $payment, string $reason): void
    {
        $statusBefore = $payment->status;
        $payment->markAsFailed($reason);
        $payment->transactions()
            ->where('external_transaction_id', $payment->external_reference)
            ->update([
                'status' => PaymentTransaction::STATUS_FAILED,
                'failure_reason' => $reason,
                'processed_at' => now(),
            ]);
        $this->recordPaymentAudit($payment->fresh(), 'payment_failed', $statusBefore, $payment->status, [
            'reason' => $reason,
        ]);
    }

    protected function shouldSimulateSuccess(): bool
    {
        if (!config('services.momo.simulate_success', false)) {
            return false;
        }

        return !app()->environment('production');
    }

    public function simulateSuccessfulPayment(Payment $payment, array $extraData = []): bool
    {
        if (!$this->shouldSimulateSuccess()) {
            return false;
        }

        $payment->refresh();

        if ($payment->status === Payment::STATUS_COMPLETED) {
            return false;
        }

        if (!$payment->external_reference) {
            $reference = $payment->reference_number ?? ('SIM-' . Str::uuid());
            $payment->update(['external_reference' => $reference]);
        }

        $data = array_merge([
            'referenceId' => $payment->external_reference,
            'externalId' => 'ORDER-' . ($payment->order_id ?? 'SIM'),
            'status' => 'SUCCESSFUL',
            'financialTransactionId' => 'SIM-' . Str::uuid(),
            'simulation_mode' => true,
        ], $extraData);

        $this->completeOrderPayment($payment->fresh(), $data);

        return true;
    }

    protected function resolveCommissionRate(?Order $order): float
    {
        if (!$order) {
            return (float) Setting::get('default_commission_rate', 10);
        }

        if ($order->commission_amount !== null && $order->total_amount > 0) {
            return round(($order->commission_amount / $order->total_amount) * 100, 2);
        }

        if ($order->commission_rate !== null) {
            return (float) $order->commission_rate;
        }

        // Prefer product-level commission if any item has it set
        $productRate = (float) ($order->orderItems
            ->map(fn ($item) => $item->product?->commission_rate)
            ->filter(fn ($rate) => $rate !== null && (float) $rate > 0)
            ->first() ?? 0);

        if ($productRate > 0) {
            return $productRate;
        }

        // Fallback to vendor rate if present
        if ($order->vendor && $order->vendor->commission_rate !== null) {
            return (float) $order->vendor->commission_rate;
        }

        return (float) Setting::get('default_commission_rate', 10);
    }

    protected function maskPhone(string $phone): string
    {
        $digits = $this->sanitizePhone($phone);
        if (strlen($digits) <= 4) {
            return str_repeat('*', strlen($digits));
        }

        return str_repeat('*', strlen($digits) - 4) . substr($digits, -4);
    }

    protected function sanitizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? $phone;
    }

    protected function calculateMiles(float $amount): int
    {
        $rate = (float) Setting::get('miles_conversion_rate', Setting::get('miles_to_currency_rate', 1000));
        if ($rate <= 0) {
            return 0;
        }

        return (int) floor($amount / $rate);
    }

    protected function recordPaymentAudit(Payment $payment, string $action, ?string $statusBefore, ?string $statusAfter, array $metadata = []): void
    {
        try {
            PaymentAuditLog::create([
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'action' => $action,
                'status_before' => $statusBefore,
                'status_after' => $statusAfter,
                'amount' => $payment->amount,
                'metadata' => $metadata,
            ]);
        } catch (\Throwable $e) {
            Log::error('payment.audit_failed', [
                'payment_id' => $payment->id,
                'action' => $action,
                'error' => $e->getMessage(),
            ]);
        }
    }
}

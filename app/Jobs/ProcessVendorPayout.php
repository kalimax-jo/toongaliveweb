<?php

namespace App\Jobs;

use App\Events\VendorPayoutCompleted;
use App\Events\VendorPayoutFailed;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Services\Momo\DisbursementClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ProcessVendorPayout implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $paymentId)
    {
        $this->queue = 'payments';
    }

    public function getPaymentId(): int
    {
        return $this->paymentId;
    }

    public function handle(DisbursementClient $disbursementClient): void
    {
        DB::transaction(function () use ($disbursementClient) {
            /** @var Payment|null $payment */
            $payment = Payment::with(['vendor.user', 'order'])
                ->lockForUpdate()
                ->find($this->paymentId);

            if (!$payment || !$payment->canBeProcessed()) {
                return;
            }

            $vendor = $payment->vendor;
            if (!$vendor) {
                $payment->markAsFailed('Vendor missing for payout', ['payment_id' => $payment->id]);
                return;
            }

            $msisdn = $this->resolveVendorMsisdn($payment);
            if (!$msisdn) {
                $payment->markAsFailed('Vendor MoMo account missing', [
                    'vendor_id' => $vendor->id,
                    'payment_id' => $payment->id,
                ]);
                Log::warning('momo.vendor_payout_missing_msisdn', [
                    'payment_id' => $payment->id,
                    'vendor_id' => $vendor->id,
                ]);
                event(new VendorPayoutFailed($payment, 'Vendor MoMo account missing'));
                return;
            }

            $transaction = $payment->transactions()->create([
                'transaction_type' => PaymentTransaction::TYPE_DEBIT,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Vendor MoMo disbursement',
                'transaction_data' => [
                    'vendor_id' => $vendor->id,
                    'msisdn' => $this->maskPhone($msisdn),
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $transaction->update([
                'reference_number' => $transaction->generateReferenceNumber(),
            ]);

            $payment->markAsProcessing();

            $payload = [
                'amount' => number_format($payment->amount, 2, '.', ''),
                'currency' => $payment->currency,
                'externalId' => 'PAYOUT-' . ($payment->order_id ?? $payment->id),
                'payee' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => $this->sanitizePhone($msisdn),
                ],
                'payerMessage' => 'Vendor commission payout',
                'payeeNote' => 'Thank you for selling on Toonga',
            ];

            if ($this->shouldSimulate()) {
                $reference = 'SIM-' . Str::uuid();
                $payment->markAsCompleted('Simulated vendor payout');
                $payment->update([
                    'external_reference' => $reference,
                ]);

                $transaction->update([
                    'status' => PaymentTransaction::STATUS_COMPLETED,
                    'processed_at' => now(),
                    'external_transaction_id' => $reference,
                    'transaction_data' => array_merge(
                        $transaction->transaction_data ?? [],
                        [
                            'simulation' => true,
                            'payload' => $payload,
                        ]
                    ),
                ]);

                event(new VendorPayoutCompleted($payment->fresh('vendor')));

                return;
            }

            try {
                $response = $disbursementClient->transfer($payload);

                $payment->markAsCompleted();
                $payment->update([
                    'external_reference' => $response['reference_id'],
                ]);

                $transaction->update([
                    'status' => PaymentTransaction::STATUS_COMPLETED,
                    'processed_at' => now(),
                    'external_transaction_id' => $response['reference_id'],
                    'transaction_data' => array_merge(
                        $transaction->transaction_data ?? [],
                        [
                            'response_status' => $response['response']->status(),
                        ]
                    ),
                ]);

                event(new VendorPayoutCompleted($payment->fresh('vendor')));
            } catch (Throwable $exception) {
                Log::error('momo.vendor_payout_failed', [
                    'payment_id' => $payment->id,
                    'message' => $exception->getMessage(),
                ]);

                $payment->markAsFailed($exception->getMessage());
                $transaction->update([
                    'status' => PaymentTransaction::STATUS_FAILED,
                    'failure_reason' => $exception->getMessage(),
                    'processed_at' => now(),
                ]);

                event(new VendorPayoutFailed($payment, $exception->getMessage()));

                throw $exception;
            }
        });
    }

    private function resolveVendorMsisdn(Payment $payment): ?string
    {
        $vendor = $payment->vendor;
        if (!$vendor) {
            return null;
        }

        $candidates = array_filter([
            $vendor->preferredMomoMsisdn(),
            $vendor->phone,
            optional($vendor->user)->phone,
        ]);

        foreach ($candidates as $candidate) {
            $normalized = $this->normalizeMsisdn($candidate);
            if ($normalized) {
                return $normalized;
            }
        }

        return null;
    }

    private function normalizeMsisdn(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }
        $digits = $this->sanitizePhone($phone);
        if (!$digits) {
            return null;
        }

        // Convert 9 digit numbers to local format (07xxxxxxx)
        if (strlen($digits) === 9 && str_starts_with($digits, '7')) {
            $digits = '0' . $digits;
        }

        // Convert international format 2507xxxxxxx to 07xxxxxxx
        if (strlen($digits) === 12 && str_starts_with($digits, '2507')) {
            $digits = '0' . substr($digits, 3);
        }

        return $digits;
    }

    private function sanitizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? $phone;
    }

    private function maskPhone(string $phone): string
    {
        $digits = $this->sanitizePhone($phone);
        if (strlen($digits) <= 4) {
            return str_repeat('*', strlen($digits));
        }

        return str_repeat('*', strlen($digits) - 4) . substr($digits, -4);
    }

    private function shouldSimulate(): bool
    {
        return config('services.momo.simulate_success', false) && !app()->environment('production');
    }
}

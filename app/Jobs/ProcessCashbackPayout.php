<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\UserMomoAccount;
use App\Services\Momo\DisbursementClient;
use App\Support\Msisdn;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ProcessCashbackPayout implements ShouldQueue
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
            $payment = Payment::with(['user', 'order'])
                ->lockForUpdate()
                ->find($this->paymentId);

            if (!$payment || !$payment->canBeProcessed()) {
                return;
            }

            if ($payment->currency === 'MILES') {
                $payment->markAsCompleted('Miles cashback already credited.');
                return;
            }

            $user = $payment->user;
            if (!$user) {
                $payment->markAsFailed('User missing for cashback payout');
                return;
            }

            $msisdn = $this->resolveUserMsisdn($user->id, $user->phone ?? null, $payment->order?->billing_address['phone'] ?? null);
            if (!$msisdn) {
                $payment->markAsFailed('User MoMo account missing', [
                    'user_id' => $user->id,
                ]);
                Log::warning('momo.cashback_missing_msisdn', [
                    'payment_id' => $payment->id,
                    'user_id' => $user->id,
                ]);
                return;
            }

            $transaction = $payment->transactions()->create([
                'transaction_type' => PaymentTransaction::TYPE_DEBIT,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'status' => PaymentTransaction::STATUS_PENDING,
                'description' => 'Customer cashback payout',
                'transaction_data' => [
                    'user_id' => $user->id,
                    'msisdn' => $this->maskPhone($msisdn),
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
            ]);
            $transaction->update([
                'reference_number' => $transaction->generateReferenceNumber(),
            ]);

            $payment->markAsProcessing();

            $payload = [
                'amount' => $this->formatAmountForCurrency((float) $payment->amount, $payment->currency),
                'currency' => $payment->currency,
                'externalId' => 'CASHBACK-' . ($payment->order_id ?? $payment->id),
                'payee' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => $msisdn,
                ],
                'payerMessage' => 'Order cashback reward',
                'payeeNote' => 'Toonga cashback',
            ];

            if ($this->shouldSimulate()) {
                $reference = 'SIM-' . Str::uuid();
                $payment->markAsCompleted('Simulated cashback payout');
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
            } catch (Throwable $exception) {
                Log::error('momo.cashback_payout_failed', [
                    'payment_id' => $payment->id,
                    'message' => $exception->getMessage(),
                ]);

                $payment->markAsFailed($exception->getMessage());
                $transaction->update([
                    'status' => PaymentTransaction::STATUS_FAILED,
                    'failure_reason' => $exception->getMessage(),
                    'processed_at' => now(),
                ]);

                throw $exception;
            }
        });
    }

    private function resolveUserMsisdn(int $userId, ?string $userPhone, ?string $billingPhone): ?string
    {
        $accounts = UserMomoAccount::where('user_id', $userId)
            ->orderByDesc('id')
            ->get();

        $cashbackAccount = $accounts->first(function ($acct) {
            $meta = is_array($acct->meta) ? $acct->meta : [];
            return !empty($meta['cashback_default']);
        });

        $defaultAccount = $accounts->firstWhere('is_default', true);
        $singleAccount = $accounts->count() === 1 ? $accounts->first() : null;

        $preferredAccount = $cashbackAccount ?? $singleAccount ?? $defaultAccount ?? $accounts->first();

        if ($preferredAccount && !empty($preferredAccount->phone)) {
            return $this->normalizeMsisdn($preferredAccount->phone);
        }

        $candidates = array_filter([
            $preferredAccount?->phone,
            $billingPhone,
            $userPhone,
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
        return Msisdn::normalizeRwanda($phone);
    }

    private function sanitizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? $phone;
    }

    private function formatAmountForCurrency(float $amount, string $currency): string
    {
        if (strtoupper($currency) === 'RWF') {
            return number_format($amount, 0, '.', '');
        }

        return number_format($amount, 2, '.', '');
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

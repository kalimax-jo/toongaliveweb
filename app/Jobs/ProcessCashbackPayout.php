<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\UserMomoAccount;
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
                'amount' => number_format($payment->amount, 2, '.', ''),
                'currency' => $payment->currency,
                'externalId' => 'CASHBACK-' . ($payment->order_id ?? $payment->id),
                'payee' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => $this->sanitizePhone($msisdn),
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
        $account = UserMomoAccount::where('user_id', $userId)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->first();

        if ($account && !empty($account->phone)) {
            return preg_replace('/\D+/', '', $account->phone);
        }

        if (!empty($billingPhone)) {
            return preg_replace('/\D+/', '', $billingPhone);
        }

        if (!empty($userPhone)) {
            return preg_replace('/\D+/', '', $userPhone);
        }

        return null;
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

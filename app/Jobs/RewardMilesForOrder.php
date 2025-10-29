<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MilesService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RewardMilesForOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly int $orderId,
        private readonly float $amountPaid,
        private readonly ?int $milesOverride = null
    ) {
        $this->queue = 'payments';
    }

    public function handle(MilesService $milesService): void
    {
        $order = Order::with('user')->find($this->orderId);
        if (!$order || !$order->user) {
            Log::warning('momo.miles_order_not_found', ['order_id' => $this->orderId]);
            return;
        }

        $miles = $this->milesOverride ?? (int) floor($this->amountPaid / 1000);

        if ($miles <= 0) {
            return;
        }

        $success = $milesService->addMiles(
            $order->user_id,
            $miles,
            "Cashback miles for order {$order->order_number}",
            'order',
            $order->id
        );

        if ($success) {
            $payment = Payment::create([
                'payment_type' => Payment::TYPE_CASHBACK,
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'amount' => $miles,
                'currency' => 'MILES',
                'status' => Payment::STATUS_COMPLETED,
                'description' => "Miles reward for order {$order->order_number}",
                'metadata' => [
                    'miles_earned' => $miles,
                    'amount_paid' => $this->amountPaid,
                    'miles_override' => $this->milesOverride,
                ],
                'reference_number' => 'TMP-' . Str::uuid(),
                'processed_at' => now(),
            ]);
            $payment->update([
                'reference_number' => $payment->generateReferenceNumber(),
            ]);
        } else {
            Log::error('momo.miles_reward_failed', [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
            ]);
        }
    }

    public function getMilesOverride(): ?int
    {
        return $this->milesOverride;
    }
}

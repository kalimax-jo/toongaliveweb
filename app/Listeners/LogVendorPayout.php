<?php

namespace App\Listeners;

use App\Events\VendorPayoutCompleted;
use App\Events\VendorPayoutFailed;
use Illuminate\Support\Facades\Log;

class LogVendorPayout
{
    public function handleVendorPayoutCompleted(VendorPayoutCompleted $event): void
    {
        Log::info('vendor.payout.completed', [
            'payment_id' => $event->payment->id,
            'vendor_id' => $event->payment->vendor_id,
            'amount' => $event->payment->amount,
        ]);
    }

    public function handleVendorPayoutFailed(VendorPayoutFailed $event): void
    {
        Log::error('vendor.payout.failed', [
            'payment_id' => $event->payment->id,
            'vendor_id' => $event->payment->vendor_id,
            'amount' => $event->payment->amount,
            'reason' => $event->reason,
        ]);
    }
}

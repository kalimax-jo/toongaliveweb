<?php

namespace App\Console\Commands;

use App\Models\Vendor;
use Illuminate\Console\Command;

class CheckVendorPayoutReadiness extends Command
{
    protected $signature = 'vendors:check-payout {--verbose}';

    protected $description = 'List vendors and whether they have a Mobile Money account configured for payouts';

    public function handle(): int
    {
        $headers = ['ID', 'Vendor', 'Vendor Phone', 'User Phone', 'Has Default MoMo', 'Ready'];
        $rows = [];

        $vendors = Vendor::with(['user'])->orderBy('business_name')->get();

        foreach ($vendors as $vendor) {
            $default = $vendor->preferredMomoMsisdn();
            $hasAccount = $default !== null;

            if ($this->option('verbose') || !$hasAccount) {
                $rows[] = [
                    $vendor->id,
                    $vendor->business_name,
                    $vendor->phone ?: '—',
                    $vendor->user?->phone ?: '—',
                    $hasAccount ? $default : 'missing',
                    $hasAccount ? '✅' : '❌',
                ];
            }
        }

        if (empty($rows)) {
            $this->info('All vendors have a MoMo payout account configured.');
            return self::SUCCESS;
        }

        $this->table($headers, $rows);

        $missing = collect($rows)->where('5', '❌')->count();
        if ($missing > 0) {
            $this->warn("Vendors missing payout details: {$missing}");
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}

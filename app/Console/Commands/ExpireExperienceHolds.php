<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireExperienceHolds extends Command
{
    protected $signature = 'experience:expire-holds';
    protected $description = 'Expire stale slot and table holds for experiences';

    public function handle(): int
    {
        $now = now();

        $slotReleased = DB::table('experience_slot_holds')
            ->where('status', 'active')
            ->where('expires_at', '<', $now)
            ->update([
                'status' => 'released',
                'updated_at' => $now,
            ]);

        $tableExpired = DB::table('experience_table_holds')
            ->where('status', 'held')
            ->where('expires_at', '<', $now)
            ->update([
                'status' => 'expired',
            ]);

        $this->info("Expired slot holds: {$slotReleased}; expired table holds: {$tableExpired}");

        return self::SUCCESS;
    }
}

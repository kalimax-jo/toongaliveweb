<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanExperienceFeedExposures extends Command
{
    protected $signature = 'experience:clean-exposures';
    protected $description = 'Clear expired cooldowns in experience feed exposures';

    public function handle(): int
    {
        $now = now();
        $count = DB::table('experience_user_feed_exposures')
            ->whereNotNull('cooldown_until')
            ->where('cooldown_until', '<', $now)
            ->update(['cooldown_until' => null, 'updated_at' => $now]);

        $this->info("Cleared {$count} exposure cooldowns.");
        return self::SUCCESS;
    }
}

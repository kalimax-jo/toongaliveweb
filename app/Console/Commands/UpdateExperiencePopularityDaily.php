<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateExperiencePopularityDaily extends Command
{
    protected $signature = 'experience:update-popularity {--date=}';
    protected $description = 'Aggregate experience popularity metrics for a date';

    public function handle(): int
    {
        $date = $this->option('date') ?: now()->toDateString();

        $rows = DB::table('experience_user_events')
            ->select('experience_id')
            ->selectRaw("sum(case when event_type = 'view_card' then 1 else 0 end) as views")
            ->selectRaw("sum(case when event_type = 'save' then 1 else 0 end) as saves")
            ->selectRaw("sum(case when event_type = 'payment_success' then 1 else 0 end) as bookings_paid")
            ->selectRaw("avg(case when event_type = 'rate' then rating_value else null end) as avg_rating")
            ->whereDate('created_at', $date)
            ->groupBy('experience_id')
            ->get();

        foreach ($rows as $row) {
            DB::table('experience_popularity_daily')->updateOrInsert(
                ['date' => $date, 'experience_id' => $row->experience_id],
                [
                    'views' => (int) $row->views,
                    'saves' => (int) $row->saves,
                    'bookings_paid' => (int) $row->bookings_paid,
                    'avg_rating' => $row->avg_rating !== null ? round((float) $row->avg_rating, 2) : null,
                    'updated_at' => now(),
                ]
            );
        }

        $this->info("Popularity updated for {$date}.");
        return self::SUCCESS;
    }
}

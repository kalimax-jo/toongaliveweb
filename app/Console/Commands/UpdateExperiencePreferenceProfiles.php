<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateExperiencePreferenceProfiles extends Command
{
    protected $signature = 'experience:update-preferences {--user_id=}';
    protected $description = 'Update experience preference profiles using recent user events';

    protected array $weights = [
        'payment_success' => 50,
        'save' => 15,
        'start_booking' => 8,
        'open_details' => 4,
        'view_card' => 1,
        'skip' => -2,
        'cancel_booking' => -6,
        'rate_5' => 30,
        'rate_4' => 20,
        'rate_3' => 8,
        'rate_2' => -10,
        'rate_1' => -20,
    ];

    public function handle(): int
    {
        $userId = $this->option('user_id');
        if ($userId) {
            $this->processUser((int) $userId);
            return self::SUCCESS;
        }

        $userIds = DB::table('experience_user_events')
            ->select('user_id')
            ->distinct()
            ->pluck('user_id');

        foreach ($userIds as $id) {
            $this->processUser((int) $id);
        }

        $this->info('Preference profiles updated.');
        return self::SUCCESS;
    }

    private function processUser(int $userId): void
    {
        $profile = DB::table('experience_user_preference_profiles')->where('user_id', $userId)->first();
        $lastProcessed = $profile->last_event_processed_at ?? null;

        $eventsQuery = DB::table('experience_user_events')
            ->where('user_id', $userId)
            ->orderBy('created_at');

        if ($lastProcessed) {
            $eventsQuery->where('created_at', '>', $lastProcessed);
        }

        $events = $eventsQuery->get();
        if ($events->isEmpty()) {
            return;
        }

        $scores = [
            'vibe_scores_json' => $this->decodeScores($profile?->vibe_scores_json),
            'occasion_scores_json' => $this->decodeScores($profile?->occasion_scores_json),
            'curated_day_scores_json' => $this->decodeScores($profile?->curated_day_scores_json),
            'vendor_scores_json' => $this->decodeScores($profile?->vendor_scores_json),
            'location_scores_json' => $this->decodeScores($profile?->location_scores_json),
            'price_band_scores_json' => $this->decodeScores($profile?->price_band_scores_json),
            'type_scores_json' => $this->decodeScores($profile?->type_scores_json),
        ];

        foreach ($events as $event) {
            $weight = $this->weightForEvent($event);
            if ($weight === 0) {
                continue;
            }

            $this->bumpScore($scores['vibe_scores_json'], $event->vibe_code, $weight);
            $this->bumpScore($scores['occasion_scores_json'], $event->occasion_code, $weight);
            $this->bumpScore($scores['curated_day_scores_json'], $event->curated_day_code, $weight);
            $this->bumpScore($scores['vendor_scores_json'], $event->vendor_id, $weight);
            $this->bumpScore($scores['location_scores_json'], $event->location_name, $weight);
            $this->bumpScore($scores['price_band_scores_json'], $event->price_band, $weight);
            $this->bumpScore($scores['type_scores_json'], $event->type_code, $weight);
        }

        DB::table('experience_user_preference_profiles')->updateOrInsert(
            ['user_id' => $userId],
            array_merge($scores, [
                'last_event_processed_at' => now(),
                'last_decay_applied_at' => $profile->last_decay_applied_at ?? null,
                'updated_at' => now(),
                'created_at' => $profile->created_at ?? now(),
            ])
        );
    }

    private function weightForEvent(object $event): int
    {
        if ($event->event_type === 'rate' && $event->rating_value) {
            return $this->weights['rate_' . (int) $event->rating_value] ?? 0;
        }

        return $this->weights[$event->event_type] ?? 0;
    }

    private function bumpScore(array &$scores, $key, int $delta): void
    {
        if ($key === null || $key === '') {
            return;
        }
        $key = (string) $key;
        $scores[$key] = ($scores[$key] ?? 0) + $delta;
    }

    private function decodeScores($json): array
    {
        if (!$json) {
            return [];
        }
        if (is_array($json)) {
            return $json;
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
    }
}

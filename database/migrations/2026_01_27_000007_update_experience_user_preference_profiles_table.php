<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experience_user_preference_profiles')) {
            return;
        }

        // Drop existing primary key (currently on user_id) so we can add an id PK.
        $pk = DB::selectOne(
            "select conname from pg_constraint where conrelid = 'experience_user_preference_profiles'::regclass and contype = 'p'"
        );
        if ($pk && isset($pk->conname)) {
            DB::statement("alter table experience_user_preference_profiles drop constraint {$pk->conname}");
        }

        // Add id primary key if missing.
        if (!Schema::hasColumn('experience_user_preference_profiles', 'id')) {
            DB::statement('alter table experience_user_preference_profiles add column id bigserial');
            DB::statement('alter table experience_user_preference_profiles add primary key (id)');
        }

        // Ensure user_id is unique.
        $unique = DB::selectOne(
            "select conname from pg_constraint where conrelid = 'experience_user_preference_profiles'::regclass and contype = 'u' and conname = 'experience_user_preference_profiles_user_id_unique'"
        );
        if (!$unique) {
            DB::statement('alter table experience_user_preference_profiles add constraint experience_user_preference_profiles_user_id_unique unique (user_id)');
        }

        // Rename score columns and convert to jsonb with defaults.
        $renames = [
            'vibe_scores_json' => 'vibe_scores',
            'occasion_scores_json' => 'occasion_scores',
            'curated_day_scores_json' => 'curated_day_scores',
            'vendor_scores_json' => 'vendor_scores',
            'location_scores_json' => 'location_scores',
            'price_band_scores_json' => 'price_band_scores',
        ];
        foreach ($renames as $from => $to) {
            if (Schema::hasColumn('experience_user_preference_profiles', $from)) {
                DB::statement("alter table experience_user_preference_profiles rename column {$from} to {$to}");
            }
            if (Schema::hasColumn('experience_user_preference_profiles', $to)) {
                DB::statement("update experience_user_preference_profiles set {$to} = '{}' where {$to} is null");
                DB::statement("alter table experience_user_preference_profiles alter column {$to} type jsonb using {$to}::jsonb");
                DB::statement("alter table experience_user_preference_profiles alter column {$to} set default '{}'::jsonb");
                DB::statement("alter table experience_user_preference_profiles alter column {$to} set not null");
            }
        }

        // Drop legacy column if present.
        if (Schema::hasColumn('experience_user_preference_profiles', 'last_recalculated_at')) {
            DB::statement('alter table experience_user_preference_profiles drop column last_recalculated_at');
        }

        // Add meta tracking columns.
        if (!Schema::hasColumn('experience_user_preference_profiles', 'last_event_processed_at')) {
            DB::statement('alter table experience_user_preference_profiles add column last_event_processed_at timestamp null');
        }
        if (!Schema::hasColumn('experience_user_preference_profiles', 'last_decay_applied_at')) {
            DB::statement('alter table experience_user_preference_profiles add column last_decay_applied_at timestamp null');
        }

        // Add created_at and ensure updated_at defaults.
        if (!Schema::hasColumn('experience_user_preference_profiles', 'created_at')) {
            DB::statement('alter table experience_user_preference_profiles add column created_at timestamp default current_timestamp');
        }
        if (Schema::hasColumn('experience_user_preference_profiles', 'updated_at')) {
            DB::statement('alter table experience_user_preference_profiles alter column updated_at set default current_timestamp');
        } else {
            DB::statement('alter table experience_user_preference_profiles add column updated_at timestamp default current_timestamp');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('experience_user_preference_profiles')) {
            return;
        }

        // Revert columns back to previous names and types.
        $renames = [
            'vibe_scores' => 'vibe_scores_json',
            'occasion_scores' => 'occasion_scores_json',
            'curated_day_scores' => 'curated_day_scores_json',
            'vendor_scores' => 'vendor_scores_json',
            'location_scores' => 'location_scores_json',
            'price_band_scores' => 'price_band_scores_json',
        ];
        foreach ($renames as $from => $to) {
            if (Schema::hasColumn('experience_user_preference_profiles', $from)) {
                DB::statement("alter table experience_user_preference_profiles alter column {$from} type json using {$from}::json");
                DB::statement("alter table experience_user_preference_profiles alter column {$from} drop default");
                DB::statement("alter table experience_user_preference_profiles alter column {$from} drop not null");
                DB::statement("alter table experience_user_preference_profiles rename column {$from} to {$to}");
            }
        }

        if (Schema::hasColumn('experience_user_preference_profiles', 'last_event_processed_at')) {
            DB::statement('alter table experience_user_preference_profiles drop column last_event_processed_at');
        }
        if (Schema::hasColumn('experience_user_preference_profiles', 'last_decay_applied_at')) {
            DB::statement('alter table experience_user_preference_profiles drop column last_decay_applied_at');
        }
        if (Schema::hasColumn('experience_user_preference_profiles', 'created_at')) {
            DB::statement('alter table experience_user_preference_profiles drop column created_at');
        }
        if (Schema::hasColumn('experience_user_preference_profiles', 'updated_at')) {
            DB::statement('alter table experience_user_preference_profiles drop column updated_at');
        }

        // Drop id PK if present and restore PK on user_id.
        if (Schema::hasColumn('experience_user_preference_profiles', 'id')) {
            $pk = DB::selectOne(
                "select conname from pg_constraint where conrelid = 'experience_user_preference_profiles'::regclass and contype = 'p'"
            );
            if ($pk && isset($pk->conname)) {
                DB::statement("alter table experience_user_preference_profiles drop constraint {$pk->conname}");
            }
            DB::statement('alter table experience_user_preference_profiles drop column id');
            DB::statement('alter table experience_user_preference_profiles add primary key (user_id)');
        }

        // Drop unique if added
        $unique = DB::selectOne(
            "select conname from pg_constraint where conrelid = 'experience_user_preference_profiles'::regclass and contype = 'u' and conname = 'experience_user_preference_profiles_user_id_unique'"
        );
        if ($unique && isset($unique->conname)) {
            DB::statement('alter table experience_user_preference_profiles drop constraint experience_user_preference_profiles_user_id_unique');
        }

        // Restore legacy column name if missing
        if (!Schema::hasColumn('experience_user_preference_profiles', 'last_recalculated_at')) {
            DB::statement('alter table experience_user_preference_profiles add column last_recalculated_at timestamp null');
        }
    }
};

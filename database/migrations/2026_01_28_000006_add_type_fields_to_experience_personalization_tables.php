<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('experience_user_events')) {
            Schema::table('experience_user_events', function (Blueprint $table) {
                if (!Schema::hasColumn('experience_user_events', 'type_code')) {
                    $table->string('type_code')->nullable()->after('curated_day_code');
                }
            });
        }

        if (Schema::hasTable('experience_user_preference_profiles')) {
            Schema::table('experience_user_preference_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('experience_user_preference_profiles', 'type_scores_json')) {
                    $table->jsonb('type_scores_json')->nullable()->after('curated_day_scores_json');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('experience_user_preference_profiles')) {
            Schema::table('experience_user_preference_profiles', function (Blueprint $table) {
                if (Schema::hasColumn('experience_user_preference_profiles', 'type_scores_json')) {
                    $table->dropColumn('type_scores_json');
                }
            });
        }

        if (Schema::hasTable('experience_user_events')) {
            Schema::table('experience_user_events', function (Blueprint $table) {
                if (Schema::hasColumn('experience_user_events', 'type_code')) {
                    $table->dropColumn('type_code');
                }
            });
        }
    }
};

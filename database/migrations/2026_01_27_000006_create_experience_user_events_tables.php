<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_user_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('event_type', [
                'view_card',
                'open_details',
                'save',
                'skip',
                'share',
                'start_booking',
                'payment_success',
                'cancel_booking',
                'rate',
            ]);
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('set null');
            $table->string('vibe_code')->nullable();
            $table->string('occasion_code')->nullable();
            $table->string('curated_day_code')->nullable();
            $table->string('location_name')->nullable();
            $table->string('price_band')->nullable();
            $table->unsignedTinyInteger('rating_value')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'idx_events_user_time');
            $table->index(['user_id', 'event_type'], 'idx_events_user_type');
            $table->index('experience_id', 'idx_events_exp');
        });

        Schema::create('experience_user_preference_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->onDelete('cascade');
            $table->json('vibe_scores_json')->nullable();
            $table->json('occasion_scores_json')->nullable();
            $table->json('curated_day_scores_json')->nullable();
            $table->json('vendor_scores_json')->nullable();
            $table->json('location_scores_json')->nullable();
            $table->json('price_band_scores_json')->nullable();
            $table->dateTime('last_recalculated_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('experience_popularity_daily', function (Blueprint $table) {
            $table->date('date');
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->integer('views')->default(0);
            $table->integer('saves')->default(0);
            $table->integer('bookings_paid')->default(0);
            $table->decimal('avg_rating', 3, 2)->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->primary(['date', 'experience_id']);
        });

        Schema::create('experience_user_feed_exposures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->integer('exposed_count')->default(1);
            $table->dateTime('last_exposed_at');
            $table->enum('last_action', ['none', 'skip', 'save', 'open_details'])->default('none');
            $table->dateTime('cooldown_until')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'experience_id'], 'uq_exposure_user_exp');
            $table->index(['user_id', 'last_exposed_at'], 'idx_exposure_user_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_user_feed_exposures');
        Schema::dropIfExists('experience_popularity_daily');
        Schema::dropIfExists('experience_user_preference_profiles');
        Schema::dropIfExists('experience_user_events');
    }
};

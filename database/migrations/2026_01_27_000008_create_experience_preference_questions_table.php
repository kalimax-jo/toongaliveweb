<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('experience_preference_questions')) {
            return;
        }

        Schema::create('experience_preference_questions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('question_type', 30);
            $table->boolean('is_required')->default(false);
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->decimal('min_value')->nullable();
            $table->decimal('max_value')->nullable();
            $table->decimal('step_value')->nullable();
            $table->string('ui_hint', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index(['active', 'sort_order'], 'idx_exp_pref_q_active_sort');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_preference_questions');
    }
};

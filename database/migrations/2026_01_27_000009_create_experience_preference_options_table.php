<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('experience_preference_options')) {
            return;
        }

        Schema::create('experience_preference_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')
                ->constrained('experience_preference_questions')
                ->onDelete('cascade');
            $table->string('code', 100);
            $table->string('label');
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->jsonb('value_json')->default(DB::raw("'{}'::jsonb"));
            $table->decimal('weight')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->unique(['question_id', 'code'], 'uq_exp_pref_opt');
            $table->index(['question_id', 'active', 'sort_order'], 'idx_exp_pref_opt_question_active_sort');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_preference_options');
    }
};

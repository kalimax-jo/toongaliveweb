<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('experience_user_preference_answers')) {
            return;
        }

        Schema::create('experience_user_preference_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('question_id')
                ->constrained('experience_preference_questions')
                ->onDelete('cascade');
            $table->foreignId('option_id')
                ->nullable()
                ->constrained('experience_preference_options')
                ->onDelete('set null');
            $table->text('free_text')->nullable();
            $table->decimal('numeric_value')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->unique(['user_id', 'question_id', 'option_id'], 'uq_exp_user_answer');
            $table->index('user_id', 'idx_exp_user_answers_user');
            $table->index('question_id', 'idx_exp_user_answers_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_user_preference_answers');
    }
};

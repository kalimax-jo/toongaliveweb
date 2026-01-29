<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_categories', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['vibe', 'occasion', 'curated_day']);
            $table->string('code')->unique();
            $table->string('label');
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique('code', 'uq_categories_code');
            $table->index(['type', 'active'], 'idx_categories_type_active');
        });

        Schema::create('experience_tags', function (Blueprint $table) {
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('experience_categories')->onDelete('cascade');
            $table->timestamp('created_at')->nullable();

            $table->primary(['experience_id', 'category_id']);
            $table->index('category_id', 'idx_tags_category');
            $table->index('experience_id', 'idx_tags_experience');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_tags');
        Schema::dropIfExists('experience_categories');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration will DROP the existing `categories` table and recreate it
     * with a cleaned/hierarchical schema. This is destructive — you said you
     * already have a backup.
     */
    public function up(): void
    {
        // Disable foreign key checks to allow dropping when other tables reference categories
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('categories');
        Schema::enableForeignKeyConstraints();

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Hierarchy
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();

            // Optional visual/UI fields
            $table->string('color', 7)->nullable()->comment('Hex color like #0EA5E9');
            $table->string('icon')->nullable()->comment('Icon classname or identifier');

            // Business defaults
            $table->decimal('default_commission_rate', 5, 2)->nullable();
            $table->enum('default_reward_type', ['miles', 'cashback', 'none'])->default('miles');

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->json('settings')->nullable()->comment('Flexible JSON for future per-category settings');

            $table->timestamps();

            $table->index(['parent_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * Recreate the previous categories shape as a rollback. This attempts to
     * restore the original columns present before this migration.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('categories');
        Schema::enableForeignKeyConstraints();

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('color', 7);
            $table->string('icon')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->decimal('default_commission_rate', 5, 2)->default(15.00);
            $table->enum('default_reward_type', ['miles', 'cashback', 'none'])->default('miles');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->longText('settings')->nullable();
            $table->timestamps();
        });
    }
};

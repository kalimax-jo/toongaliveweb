<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Travel, Cars, Beverage, Houses, Night Life
            $table->string('slug')->unique(); // travel, cars, beverage, houses, night-life
            $table->text('description');
            $table->string('color', 7); // Hex color code like #0EA5E9
            $table->string('icon')->nullable(); // Icon class or name
            $table->decimal('default_commission_rate', 5, 2)->default(15.00); // Default commission %
            $table->enum('default_reward_type', ['miles', 'cashback', 'none'])->default('miles');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->json('settings')->nullable(); // Additional category settings
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

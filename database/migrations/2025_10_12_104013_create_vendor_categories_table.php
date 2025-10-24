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
        Schema::create('vendor_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('commission_rate', 5, 2)->nullable(); // Category-specific commission rate
            $table->enum('reward_type', ['miles', 'cashback', 'none'])->nullable(); // Category-specific reward
            $table->boolean('is_primary')->default(false); // Mark primary category
            $table->timestamps();
            
            // Ensure each vendor-category combination is unique
            $table->unique(['vendor_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_categories');
    }
};

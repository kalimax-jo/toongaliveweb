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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique(); // Currency code like RWF, USD, EUR
            $table->string('symbol', 10); // Currency symbol like ₹, $, €
            $table->string('name'); // Full currency name like "Rwandan Franc"
            $table->decimal('exchange_rate', 10, 4)->default(1.0000); // Exchange rate to base currency
            $table->boolean('is_default')->default(false); // Default currency for the system
            $table->boolean('is_active')->default(true); // Active status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};

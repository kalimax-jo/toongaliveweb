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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Setting key like 'site_name', 'default_currency'
            $table->text('value')->nullable(); // Setting value (can be JSON for complex data)
            $table->string('type')->default('string'); // Data type: string, boolean, integer, json, array
            $table->string('category')->default('general'); // Category: general, currency, commission, notifications, email, security
            $table->string('label'); // Human readable label
            $table->text('description')->nullable(); // Description of the setting
            $table->boolean('is_public')->default(false); // Can be accessed by frontend
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

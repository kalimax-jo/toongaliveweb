<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // mobile_money, card, bank
            $table->string('provider')->nullable(); // mtn, airtel, visa, mastercard
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable(); // phone or masked pan
            $table->string('last4')->nullable();
            $table->string('brand')->nullable();
            $table->boolean('is_default')->default(true);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_payment_methods');
    }
};


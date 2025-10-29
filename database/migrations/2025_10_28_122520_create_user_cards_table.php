<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('brand')->nullable(); // visa, mastercard, etc.
            $table->string('token')->nullable(); // gateway token - preferred
            $table->string('masked')->nullable(); // masked PAN for display
            $table->string('last4')->nullable();
            $table->string('expiry_month', 2)->nullable();
            $table->string('expiry_year', 4)->nullable();
            $table->boolean('is_default')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index(['user_id','is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_cards');
    }
};

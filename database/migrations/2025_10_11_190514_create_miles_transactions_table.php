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
        Schema::create('miles_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['earned', 'redeemed', 'expired', 'bonus', 'refund']);
            $table->decimal('amount', 12, 2); // Positive for earned, negative for redeemed
            $table->decimal('balance_after', 12, 2); // Miles balance after this transaction
            $table->string('reference_type')->nullable(); // order, partner_offer, manual, etc.
            $table->unsignedBigInteger('reference_id')->nullable(); // ID of the reference
            $table->text('description');
            $table->date('expires_at')->nullable(); // For earned miles
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('miles_transactions');
    }
};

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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->string('transaction_type'); // 'debit', 'credit', 'refund', 'adjustment'
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('status'); // 'pending', 'completed', 'failed'
            $table->text('description')->nullable();
            $table->string('reference_number')->unique();
            $table->string('external_transaction_id')->nullable();
            $table->json('transaction_data')->nullable(); // API response, etc.
            $table->timestamp('processed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

            // Indexes
            $table->index(['payment_id', 'status']);
            $table->index('reference_number');
            $table->index('transaction_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};

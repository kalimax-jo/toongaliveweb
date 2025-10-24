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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_type'); // 'cashback', 'commission', 'vendor_share'
            $table->string('reference_number')->unique();
            $table->unsignedBigInteger('user_id')->nullable(); // For cashback payments
            $table->unsignedBigInteger('vendor_id')->nullable(); // For vendor share payments
            $table->unsignedBigInteger('partner_id')->nullable(); // For commission payments
            $table->unsignedBigInteger('order_id')->nullable(); // Related order
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('status')->default('pending'); // pending, processing, completed, failed, cancelled
            $table->string('payment_method')->nullable(); // mobile_money, bank_transfer, cash
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Additional payment details
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->string('external_reference')->nullable(); // Third-party payment reference
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
            $table->foreign('partner_id')->references('id')->on('partners')->onDelete('set null');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');

            // Indexes
            $table->index(['payment_type', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['vendor_id', 'status']);
            $table->index(['partner_id', 'status']);
            $table->index('reference_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

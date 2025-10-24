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
        Schema::create('commission_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->string('commission_type'); // 'platform_fee', 'referral_bonus', 'performance_bonus'
            $table->decimal('commission_rate', 5, 2)->nullable(); // Percentage rate
            $table->decimal('base_amount', 15, 2); // Amount commission is calculated on
            $table->decimal('commission_amount', 15, 2); // Calculated commission
            $table->string('calculation_method'); // 'percentage', 'fixed', 'tiered'
            $table->json('calculation_details')->nullable(); // Breakdown of calculation
            $table->date('period_start')->nullable(); // Commission period
            $table->date('period_end')->nullable();
            $table->integer('transaction_count')->default(0); // Number of transactions
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

            // Indexes
            $table->index(['payment_id', 'commission_type']);
            $table->index(['period_start', 'period_end']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_payments');
    }
};

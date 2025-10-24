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
        Schema::table('miles_transactions', function (Blueprint $table) {
            // Add fields for batch tracking and FIFO expiration
            $table->decimal('remaining_amount', 12, 2)->default(0)->after('amount'); // Track remaining amount for earned miles
            $table->boolean('is_expired')->default(false)->after('expires_at'); // Flag for expired batches
            $table->string('batch_id')->nullable()->after('user_id'); // Group related transactions
            
            // Add indexes for efficient queries
            $table->index(['user_id', 'type', 'is_expired', 'expires_at']);
            $table->index(['batch_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('miles_transactions', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'type', 'is_expired', 'expires_at']);
            $table->dropIndex(['batch_id']);
            $table->dropColumn(['remaining_amount', 'is_expired', 'batch_id']);
        });
    }
};

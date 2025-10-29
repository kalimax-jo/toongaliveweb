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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'currency_id')) {
                $table->foreignId('currency_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('currencies')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference')
                    ->nullable()
                    ->after('payment_transaction_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'payment_reference')) {
                $table->dropColumn('payment_reference');
            }

            if (Schema::hasColumn('orders', 'currency_id')) {
                $table->dropConstrainedForeignId('currency_id');
            }
        });
    }
};

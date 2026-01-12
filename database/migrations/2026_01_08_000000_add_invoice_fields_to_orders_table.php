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
            if (!Schema::hasColumn('orders', 'invoice_path')) {
                $table->string('invoice_path')->nullable()->after('delivery_qr_token');
            }
            if (!Schema::hasColumn('orders', 'invoice_generated_at')) {
                $table->timestamp('invoice_generated_at')->nullable()->after('invoice_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'invoice_generated_at')) {
                $table->dropColumn('invoice_generated_at');
            }
            if (Schema::hasColumn('orders', 'invoice_path')) {
                $table->dropColumn('invoice_path');
            }
        });
    }
};

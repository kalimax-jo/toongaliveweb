<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_pay_base')) {
                $table->decimal('delivery_pay_base', 12, 2)->nullable()->after('delivery_bonus_deduct_amount');
            }
            if (!Schema::hasColumn('orders', 'delivery_pay_final')) {
                $table->decimal('delivery_pay_final', 12, 2)->nullable()->after('delivery_pay_base');
            }
            if (!Schema::hasColumn('orders', 'delivery_confirmed_by')) {
                $table->unsignedBigInteger('delivery_confirmed_by')->nullable()->after('delivery_confirmed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_confirmed_by')) {
                $table->dropColumn('delivery_confirmed_by');
            }
            if (Schema::hasColumn('orders', 'delivery_pay_final')) {
                $table->dropColumn('delivery_pay_final');
            }
            if (Schema::hasColumn('orders', 'delivery_pay_base')) {
                $table->dropColumn('delivery_pay_base');
            }
        });
    }
};

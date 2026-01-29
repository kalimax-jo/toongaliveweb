<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_bonus_base')) {
                $table->decimal('delivery_bonus_base', 10, 2)->nullable()->after('delivery_confirmed_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_bonus_final')) {
                $table->decimal('delivery_bonus_final', 10, 2)->nullable()->after('delivery_bonus_base');
            }
            if (!Schema::hasColumn('orders', 'delivery_bonus_deductions')) {
                $table->unsignedInteger('delivery_bonus_deductions')->default(0)->after('delivery_bonus_final');
            }
            if (!Schema::hasColumn('orders', 'delivery_bonus_max_minutes')) {
                $table->unsignedInteger('delivery_bonus_max_minutes')->nullable()->after('delivery_bonus_deductions');
            }
            if (!Schema::hasColumn('orders', 'delivery_bonus_deduct_interval_minutes')) {
                $table->unsignedInteger('delivery_bonus_deduct_interval_minutes')->nullable()->after('delivery_bonus_max_minutes');
            }
            if (!Schema::hasColumn('orders', 'delivery_bonus_deduct_amount')) {
                $table->decimal('delivery_bonus_deduct_amount', 10, 2)->nullable()->after('delivery_bonus_deduct_interval_minutes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_bonus_deduct_amount')) {
                $table->dropColumn('delivery_bonus_deduct_amount');
            }
            if (Schema::hasColumn('orders', 'delivery_bonus_deduct_interval_minutes')) {
                $table->dropColumn('delivery_bonus_deduct_interval_minutes');
            }
            if (Schema::hasColumn('orders', 'delivery_bonus_max_minutes')) {
                $table->dropColumn('delivery_bonus_max_minutes');
            }
            if (Schema::hasColumn('orders', 'delivery_bonus_deductions')) {
                $table->dropColumn('delivery_bonus_deductions');
            }
            if (Schema::hasColumn('orders', 'delivery_bonus_final')) {
                $table->dropColumn('delivery_bonus_final');
            }
            if (Schema::hasColumn('orders', 'delivery_bonus_base')) {
                $table->dropColumn('delivery_bonus_base');
            }
        });
    }
};

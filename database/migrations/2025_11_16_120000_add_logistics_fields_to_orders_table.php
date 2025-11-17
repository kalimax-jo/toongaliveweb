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
            if (!Schema::hasColumn('orders', 'pickup_status')) {
                $table->string('pickup_status')->default('awaiting_pickup')->after('delivered_at');
            }

            if (!Schema::hasColumn('orders', 'picked_up_at')) {
                $table->timestamp('picked_up_at')->nullable()->after('pickup_status');
            }

            if (!Schema::hasColumn('orders', 'delivery_confirmed_at')) {
                $table->timestamp('delivery_confirmed_at')->nullable()->after('picked_up_at');
            }

            if (!Schema::hasColumn('orders', 'driver_name')) {
                $table->string('driver_name')->nullable()->after('delivery_confirmed_at');
            }

            if (!Schema::hasColumn('orders', 'driver_phone')) {
                $table->string('driver_phone')->nullable()->after('driver_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'driver_phone')) {
                $table->dropColumn('driver_phone');
            }
            if (Schema::hasColumn('orders', 'driver_name')) {
                $table->dropColumn('driver_name');
            }
            if (Schema::hasColumn('orders', 'delivery_confirmed_at')) {
                $table->dropColumn('delivery_confirmed_at');
            }
            if (Schema::hasColumn('orders', 'picked_up_at')) {
                $table->dropColumn('picked_up_at');
            }
            if (Schema::hasColumn('orders', 'pickup_status')) {
                $table->dropColumn('pickup_status');
            }
        });
    }
};

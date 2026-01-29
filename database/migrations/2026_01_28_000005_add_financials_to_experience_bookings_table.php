<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experience_bookings')) {
            return;
        }

        Schema::table('experience_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('experience_bookings', 'commission_rate')) {
                $table->decimal('commission_rate', 5, 2)->nullable()->after('total');
            }
            if (!Schema::hasColumn('experience_bookings', 'commission_amount')) {
                $table->decimal('commission_amount', 12, 2)->default(0)->after('commission_rate');
            }
            if (!Schema::hasColumn('experience_bookings', 'vendor_amount')) {
                $table->decimal('vendor_amount', 12, 2)->default(0)->after('commission_amount');
            }
            if (!Schema::hasColumn('experience_bookings', 'toonga_amount')) {
                $table->decimal('toonga_amount', 12, 2)->default(0)->after('vendor_amount');
            }
            if (!Schema::hasColumn('experience_bookings', 'cashback_amount')) {
                $table->decimal('cashback_amount', 12, 2)->default(0)->after('toonga_amount');
            }
            if (!Schema::hasColumn('experience_bookings', 'miles_earned')) {
                $table->integer('miles_earned')->default(0)->after('cashback_amount');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('experience_bookings')) {
            return;
        }

        Schema::table('experience_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('experience_bookings', 'miles_earned')) {
                $table->dropColumn('miles_earned');
            }
            if (Schema::hasColumn('experience_bookings', 'cashback_amount')) {
                $table->dropColumn('cashback_amount');
            }
            if (Schema::hasColumn('experience_bookings', 'toonga_amount')) {
                $table->dropColumn('toonga_amount');
            }
            if (Schema::hasColumn('experience_bookings', 'vendor_amount')) {
                $table->dropColumn('vendor_amount');
            }
            if (Schema::hasColumn('experience_bookings', 'commission_amount')) {
                $table->dropColumn('commission_amount');
            }
            if (Schema::hasColumn('experience_bookings', 'commission_rate')) {
                $table->dropColumn('commission_rate');
            }
        });
    }
};

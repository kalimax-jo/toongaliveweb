<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (!Schema::hasColumn('experiences', 'can_have_cashback')) {
                $table->boolean('can_have_cashback')->default(false)->after('booking_mode');
            }
            if (!Schema::hasColumn('experiences', 'cashback_percentage')) {
                $table->decimal('cashback_percentage', 5, 2)->nullable()->after('can_have_cashback');
            }
            if (!Schema::hasColumn('experiences', 'can_have_miles')) {
                $table->boolean('can_have_miles')->default(false)->after('cashback_percentage');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (Schema::hasColumn('experiences', 'can_have_miles')) {
                $table->dropColumn('can_have_miles');
            }
            if (Schema::hasColumn('experiences', 'cashback_percentage')) {
                $table->dropColumn('cashback_percentage');
            }
            if (Schema::hasColumn('experiences', 'can_have_cashback')) {
                $table->dropColumn('can_have_cashback');
            }
        });
    }
};

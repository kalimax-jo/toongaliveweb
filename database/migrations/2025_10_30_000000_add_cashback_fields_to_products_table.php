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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'can_have_cashback')) {
                $table->boolean('can_have_cashback')
                    ->default(false)
                    ->after('can_have_miles');
            }

            if (!Schema::hasColumn('products', 'cashback_percentage')) {
                $table->decimal('cashback_percentage', 5, 2)
                    ->nullable()
                    ->after('can_have_cashback');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'cashback_percentage')) {
                $table->dropColumn('cashback_percentage');
            }

            if (Schema::hasColumn('products', 'can_have_cashback')) {
                $table->dropColumn('can_have_cashback');
            }
        });
    }
};

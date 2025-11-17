<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reel_products', function (Blueprint $table) {
            if (!Schema::hasColumn('reel_products', 'product_id')) {
                $table->foreignId('product_id')
                    ->nullable()
                    ->after('vendor_id')
                    ->constrained('products')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('reel_products', function (Blueprint $table) {
            if (Schema::hasColumn('reel_products', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }
        });
    }
};


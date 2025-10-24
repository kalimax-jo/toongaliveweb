<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_attribute_values')) return;

        Schema::table('product_attribute_values', function (Blueprint $table) {
            try { $table->index(['product_id', 'attribute_id'], 'pav_product_attribute_idx'); } catch (\Throwable $e) { \Log::info('Index pav_product_attribute_idx already exists'); }
            try { $table->index('attribute_option_id', 'pav_option_idx'); } catch (\Throwable $e) { \Log::info('Index pav_option_idx already exists'); }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('product_attribute_values')) return;

        Schema::table('product_attribute_values', function (Blueprint $table) {
            try { $table->dropIndex('pav_product_attribute_idx'); } catch (\Throwable $e) {}
            try { $table->dropIndex('pav_option_idx'); } catch (\Throwable $e) {}
        });
    }
};


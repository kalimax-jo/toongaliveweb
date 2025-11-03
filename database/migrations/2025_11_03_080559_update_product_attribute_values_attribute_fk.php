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
        if (!Schema::hasTable('product_attribute_values') || !Schema::hasColumn('product_attribute_values', 'attribute_id')) {
            return;
        }

        Schema::table('product_attribute_values', function (Blueprint $table) {
            // Guard against missing legacy FK (older installs without constraints)
            try {
                $table->dropForeign(['attribute_id']);
            } catch (\Throwable $e) {
                // ignore if FK absent
            }
        });

        Schema::table('product_attribute_values', function (Blueprint $table) {
            $table->foreign('attribute_id')
                ->references('id')
                ->on('category_attributes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('product_attribute_values') || !Schema::hasColumn('product_attribute_values', 'attribute_id')) {
            return;
        }

        Schema::table('product_attribute_values', function (Blueprint $table) {
            try {
                $table->dropForeign(['attribute_id']);
            } catch (\Throwable $e) {
                // ignore if FK absent
            }
        });

        Schema::table('product_attribute_values', function (Blueprint $table) {
            $table->foreign('attribute_id')
                ->references('id')
                ->on('attributes')
                ->onDelete('cascade');
        });
    }
};

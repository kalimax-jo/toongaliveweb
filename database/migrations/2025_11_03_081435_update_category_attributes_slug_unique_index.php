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
        if (!Schema::hasTable('category_attributes')) {
            return;
        }

        Schema::table('category_attributes', function (Blueprint $table) {
            try {
                $table->dropUnique('category_attributes_slug_unique');
            } catch (\Throwable $e) {
                // Index might already be gone on fresh installs; ignore.
            }
        });

        Schema::table('category_attributes', function (Blueprint $table) {
            $table->unique(['slug', 'category_id', 'subcategory_id'], 'category_attributes_slug_category_subcategory_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('category_attributes')) {
            return;
        }

        Schema::table('category_attributes', function (Blueprint $table) {
            try {
                $table->dropUnique('category_attributes_slug_category_subcategory_unique');
            } catch (\Throwable $e) {
                // Ignore if index missing
            }
        });

        Schema::table('category_attributes', function (Blueprint $table) {
            $table->unique('slug', 'category_attributes_slug_unique');
        });
    }
};

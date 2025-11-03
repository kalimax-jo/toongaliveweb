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
        if (Schema::hasTable('subcategories') && Schema::hasColumn('subcategories', 'category_id')) {
            Schema::table('subcategories', function (Blueprint $table) {
                // Drop the legacy FK that pointed to top_level_categories
                $table->dropForeign('subcategories_category_id_foreign');

                // Recreate FK so subcategories reference categories.id
                $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
            });
        }

        if (Schema::hasTable('category_attributes') && Schema::hasColumn('category_attributes', 'category_id')) {
            Schema::table('category_attributes', function (Blueprint $table) {
                $table->dropForeign('category_attributes_category_id_foreign');

                $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('category_attributes') && Schema::hasColumn('category_attributes', 'category_id')) {
            Schema::table('category_attributes', function (Blueprint $table) {
                $table->dropForeign('category_attributes_category_id_foreign');

                $table->foreign('category_id')
                    ->references('id')
                    ->on('top_level_categories')
                    ->onDelete('cascade');
            });
        }

        if (Schema::hasTable('subcategories') && Schema::hasColumn('subcategories', 'category_id')) {
            Schema::table('subcategories', function (Blueprint $table) {
                $table->dropForeign('subcategories_category_id_foreign');

                $table->foreign('category_id')
                    ->references('id')
                    ->on('top_level_categories')
                    ->onDelete('cascade');
            });
        }
    }
};

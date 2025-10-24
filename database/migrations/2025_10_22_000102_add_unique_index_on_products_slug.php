<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'slug')) return;

        try {
            $dbName = DB::getDatabaseName();
            $existsByName = DB::selectOne(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
                [$dbName, 'products', 'products_slug_unique']
            );
            $existsUniqueOnSlug = DB::selectOne(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND column_name = ? AND non_unique = 0 LIMIT 1',
                [$dbName, 'products', 'slug']
            );

            if (!$existsByName && !$existsUniqueOnSlug) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique('slug', 'products_slug_unique');
                });
            }
        } catch (\Throwable $e) {
            \Log::info('Skipping products.slug unique index creation', ['error' => $e->getMessage()]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('products')) return;
        try {
            DB::statement('ALTER TABLE products DROP INDEX products_slug_unique');
        } catch (\Throwable $e) {
            \Log::info('products.slug unique index was not dropped', ['error' => $e->getMessage()]);
        }
    }
};


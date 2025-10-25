<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            return; // nothing to do if table does not exist
        }

        // Try to drop FK/index by conventional names first (cross-driver safe)
        try {
            Schema::table('categories', function (Blueprint $table) {
                try { $table->dropForeign(['parent_id']); } catch (\Throwable $e) {}
                try { $table->dropIndex(['parent_id']); } catch (\Throwable $e) {}
            });
        } catch (\Throwable $e) {
            // best-effort, continue
        }

        // For MySQL/MariaDB, also attempt to drop using information_schema to catch custom FK names
        try {
            $driver = DB::getDriverName();
            if (in_array(strtolower((string) $driver), ['mysql', 'mariadb'])) {
                $dbName = DB::getDatabaseName();
                $results = DB::select(
                    'SELECT CONSTRAINT_NAME AS constraint_name FROM information_schema.key_column_usage WHERE table_schema = ? AND table_name = ? AND column_name = ? AND referenced_table_name IS NOT NULL',
                    [$dbName, 'categories', 'parent_id']
                );

                foreach ($results as $r) {
                    $fk = $r->constraint_name ?? null;
                    if ($fk) {
                        DB::statement('ALTER TABLE `categories` DROP FOREIGN KEY `'.$fk.'`');
                    }
                }
            }
        } catch (\Throwable $e) {
            logger()->warning('Best-effort FK drop for categories.parent_id failed: '.$e->getMessage());
        }

        // Now drop the column if it exists
        try {
            Schema::disableForeignKeyConstraints();
            if (Schema::hasColumn('categories', 'parent_id')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->dropColumn('parent_id');
                });
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        if (! Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->foreignId('parent_id')->nullable()->after('id');
            });

            // Add the FK in a separate call to avoid platform-specific issues
            try {
                Schema::table('categories', function (Blueprint $table) {
                    $table->foreign('parent_id')->references('id')->on('categories')->nullOnDelete();
                });
            } catch (\Throwable $e) {
                // If FK creation fails (e.g., SQLite), leave the nullable column in place
                logger()->warning('Unable to recreate FK for categories.parent_id in down(): '.$e->getMessage());
            }
        }
    }
};

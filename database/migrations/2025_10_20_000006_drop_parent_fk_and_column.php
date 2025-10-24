<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) find any foreign key constraint referencing categories.parent_id and drop it
        try {
            $dbName = DB::getDatabaseName();
            $results = DB::select(
                'SELECT CONSTRAINT_NAME AS constraint_name FROM information_schema.key_column_usage WHERE table_schema = ? AND table_name = ? AND column_name = ? AND referenced_table_name IS NOT NULL',
                [$dbName, 'categories', 'parent_id']
            );

            foreach ($results as $r) {
                $fk = $r->constraint_name;
                if ($fk) {
                    DB::statement("ALTER TABLE `categories` DROP FOREIGN KEY `" . $fk . "`");
                }
            }
        } catch (\Exception $e) {
            // Log and continue
            logger()->warning('Failed to drop categories.parent_id FK via information_schema: ' . $e->getMessage());
        }

        // 2) Now drop the column if exists
        Schema::disableForeignKeyConstraints();
        if (Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
            }
        });
    }
};

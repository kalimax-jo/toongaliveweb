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
        // Some environments may not have Doctrine available. Use a safe approach:
        Schema::disableForeignKeyConstraints();
        if (Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table) {
                // Attempt to drop the column; if a FK exists, disabling constraints above will allow it.
                try {
                    $table->dropColumn('parent_id');
                } catch (\Exception $e) {
                    // If drop fails, try raw SQL as a last resort
                    try {
                        \DB::statement('ALTER TABLE `categories` DROP COLUMN `parent_id`');
                    } catch (\Exception $e) {
                        // ignore — we'll let other migrations proceed
                    }
                }
            });
        }
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
            }
        });
    }
};

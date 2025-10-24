<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to avoid requiring doctrine/dbal for column type changes
        DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(50) NOT NULL DEFAULT 'user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to enum with a conservative set. WARNING: this may fail if values outside the enum exist.
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','sales','user') NOT NULL DEFAULT 'user'");
    }
};

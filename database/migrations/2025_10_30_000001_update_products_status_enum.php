<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove legacy 'draft' status and default new products to 'pending'.
     */
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        if (Schema::hasColumn('products', 'status')) {
            DB::statement("UPDATE products SET status = 'pending' WHERE status = 'draft'");
            $statusColumn = DB::select("SHOW COLUMNS FROM products WHERE Field = 'status'");
            if (!empty($statusColumn)) {
                $type = strtolower($statusColumn[0]->Type ?? '');
                if (strpos($type, 'enum') !== false) {
                    DB::statement("ALTER TABLE products MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
                }
            }
        }

        if (Schema::hasColumn('products', 'approval_status')) {
            DB::statement("UPDATE products SET approval_status = 'pending' WHERE approval_status = 'draft'");
            $approvalColumn = DB::select("SHOW COLUMNS FROM products WHERE Field = 'approval_status'");
            if (!empty($approvalColumn)) {
                $type = strtolower($approvalColumn[0]->Type ?? '');
                if (strpos($type, 'enum') !== false) {
                    DB::statement("ALTER TABLE products MODIFY COLUMN approval_status ENUM('pending','approved','rejected') NULL DEFAULT 'pending'");
                }
            }
        }
    }

    /**
     * Restore the previous enum definition that included 'draft'.
     */
    public function down(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        if (Schema::hasColumn('products', 'status')) {
            $statusColumn = DB::select("SHOW COLUMNS FROM products WHERE Field = 'status'");
            if (!empty($statusColumn)) {
                $type = strtolower($statusColumn[0]->Type ?? '');
                if (strpos($type, 'enum') !== false) {
                    DB::statement("ALTER TABLE products MODIFY COLUMN status ENUM('draft','pending','approved','rejected') NOT NULL DEFAULT 'draft'");
                }
            }
        }

        if (Schema::hasColumn('products', 'approval_status')) {
            $approvalColumn = DB::select("SHOW COLUMNS FROM products WHERE Field = 'approval_status'");
            if (!empty($approvalColumn)) {
                $type = strtolower($approvalColumn[0]->Type ?? '');
                if (strpos($type, 'enum') !== false) {
                    DB::statement("ALTER TABLE products MODIFY COLUMN approval_status ENUM('draft','pending','approved','rejected') NULL DEFAULT 'draft'");
                }
            }
        }
    }
};

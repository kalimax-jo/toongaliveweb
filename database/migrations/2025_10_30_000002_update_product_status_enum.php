<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'product_status')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement("UPDATE products SET product_status = 'inactive' WHERE product_status IS NULL OR product_status NOT IN ('active','inactive')");
        DB::statement("ALTER TABLE products MODIFY COLUMN product_status ENUM('active','inactive') NOT NULL DEFAULT 'inactive'");
    }

    public function down(): void
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'product_status')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement("ALTER TABLE products MODIFY COLUMN product_status VARCHAR(50) NOT NULL DEFAULT 'inactive'");
    }
};

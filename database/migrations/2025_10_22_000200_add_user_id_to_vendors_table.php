<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vendors')) return;
        Schema::table('vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('vendors', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('category_id');
                $table->index('user_id', 'vendors_user_id_index');
                // Do not add FK to avoid failures on legacy data; can be added later when clean
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('vendors')) return;
        Schema::table('vendors', function (Blueprint $table) {
            if (Schema::hasColumn('vendors', 'user_id')) {
                $table->dropIndex('vendors_user_id_index');
                $table->dropColumn('user_id');
            }
        });
    }
};


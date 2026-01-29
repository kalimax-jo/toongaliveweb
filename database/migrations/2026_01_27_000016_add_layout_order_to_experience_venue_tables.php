<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experience_venue_tables')) {
            return;
        }

        Schema::table('experience_venue_tables', function (Blueprint $table) {
            if (!Schema::hasColumn('experience_venue_tables', 'layout_order')) {
                $table->integer('layout_order')->default(0)->after('active');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('experience_venue_tables')) {
            return;
        }

        Schema::table('experience_venue_tables', function (Blueprint $table) {
            if (Schema::hasColumn('experience_venue_tables', 'layout_order')) {
                $table->dropColumn('layout_order');
            }
        });
    }
};

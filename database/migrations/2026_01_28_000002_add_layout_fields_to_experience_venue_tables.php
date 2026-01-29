<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experience_venue_tables', function (Blueprint $table) {
            if (!Schema::hasColumn('experience_venue_tables', 'layout_x')) {
                $table->integer('layout_x')->nullable()->after('layout_order');
            }
            if (!Schema::hasColumn('experience_venue_tables', 'layout_y')) {
                $table->integer('layout_y')->nullable()->after('layout_x');
            }
            if (!Schema::hasColumn('experience_venue_tables', 'layout_w')) {
                $table->integer('layout_w')->nullable()->after('layout_y');
            }
            if (!Schema::hasColumn('experience_venue_tables', 'layout_h')) {
                $table->integer('layout_h')->nullable()->after('layout_w');
            }
            if (!Schema::hasColumn('experience_venue_tables', 'layout_rotation')) {
                $table->integer('layout_rotation')->nullable()->after('layout_h');
            }
        });
    }

    public function down(): void
    {
        Schema::table('experience_venue_tables', function (Blueprint $table) {
            if (Schema::hasColumn('experience_venue_tables', 'layout_rotation')) {
                $table->dropColumn('layout_rotation');
            }
            if (Schema::hasColumn('experience_venue_tables', 'layout_h')) {
                $table->dropColumn('layout_h');
            }
            if (Schema::hasColumn('experience_venue_tables', 'layout_w')) {
                $table->dropColumn('layout_w');
            }
            if (Schema::hasColumn('experience_venue_tables', 'layout_y')) {
                $table->dropColumn('layout_y');
            }
            if (Schema::hasColumn('experience_venue_tables', 'layout_x')) {
                $table->dropColumn('layout_x');
            }
        });
    }
};

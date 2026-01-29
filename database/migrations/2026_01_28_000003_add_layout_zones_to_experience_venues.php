<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experience_venues', function (Blueprint $table) {
            if (!Schema::hasColumn('experience_venues', 'layout_zones_json')) {
                $table->json('layout_zones_json')->nullable()->after('lng');
            }
        });
    }

    public function down(): void
    {
        Schema::table('experience_venues', function (Blueprint $table) {
            if (Schema::hasColumn('experience_venues', 'layout_zones_json')) {
                $table->dropColumn('layout_zones_json');
            }
        });
    }
};

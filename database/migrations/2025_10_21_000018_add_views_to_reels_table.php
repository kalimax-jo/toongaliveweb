<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reels', function (Blueprint $table) {
            if (!Schema::hasColumn('reels', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('saves_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reels', function (Blueprint $table) {
            if (Schema::hasColumn('reels', 'views_count')) {
                $table->dropColumn('views_count');
            }
        });
    }
};


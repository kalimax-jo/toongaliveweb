<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            $table->json('visibilities_json')->nullable()->after('visibility');
        });

        if (Schema::hasColumn('media_assets', 'visibility')) {
            DB::table('media_assets')->whereNull('visibilities_json')->update([
                'visibilities_json' => DB::raw("jsonb_build_array(visibility)"),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            $table->dropColumn('visibilities_json');
        });
    }
};

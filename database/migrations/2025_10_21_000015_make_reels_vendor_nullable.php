<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reels', function (Blueprint $table) {
            // make vendor_id nullable if it's not already
            if (Schema::hasColumn('reels', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->nullable()->change();
            }
        });
    }

    public function down()
    {
        Schema::table('reels', function (Blueprint $table) {
            if (Schema::hasColumn('reels', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->nullable(false)->change();
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reels', function (Blueprint $table) {
            if (!Schema::hasColumn('reels', 'duration')) {
                $table->string('duration')->nullable()->after('thumbnail');
            }
            if (!Schema::hasColumn('reels', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('duration');
            }
            if (!Schema::hasColumn('reels', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('reels', function (Blueprint $table) {
            if (Schema::hasColumn('reels', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('reels', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('reels', 'duration')) {
                $table->dropColumn('duration');
            }
        });
    }
};

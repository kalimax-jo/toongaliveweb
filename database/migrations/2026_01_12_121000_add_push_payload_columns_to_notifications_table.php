<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'title')) {
                $table->string('title')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('notifications', 'body')) {
                $table->text('body')->nullable()->after('title');
            }
            if (!Schema::hasColumn('notifications', 'category')) {
                $table->string('category')->nullable()->after('body');
            }
            if (!Schema::hasColumn('notifications', 'channel')) {
                $table->string('channel')->nullable()->after('category');
            }
            if (!Schema::hasColumn('notifications', 'status')) {
                $table->string('status')->nullable()->after('channel');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (Schema::hasColumn('notifications', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('notifications', 'channel')) {
                $table->dropColumn('channel');
            }
            if (Schema::hasColumn('notifications', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('notifications', 'body')) {
                $table->dropColumn('body');
            }
            if (Schema::hasColumn('notifications', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'platform')) {
                $table->string('platform')->nullable();
            }
            if (!Schema::hasColumn('notifications', 'min_version')) {
                $table->string('min_version')->nullable();
            }
            if (!Schema::hasColumn('notifications', 'target_role')) {
                $table->string('target_role')->nullable();
            }
            if (!Schema::hasColumn('notifications', 'target_user_ids')) {
                $table->json('target_user_ids')->nullable();
            }
            if (!Schema::hasColumn('notifications', 'image_url')) {
                $table->string('image_url')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn([
                'platform',
                'min_version',
                'target_role',
                'target_user_ids',
                'image_url',
            ]);
        });
    }
};

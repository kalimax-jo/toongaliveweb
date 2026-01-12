<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('reels', 'moderation_reason')) {
            Schema::table('reels', function (Blueprint $table) {
                $table->text('moderation_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reels', 'moderation_reason')) {
            Schema::table('reels', function (Blueprint $table) {
                $table->dropColumn('moderation_reason');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'reel_id')) {
                $table->foreignId('reel_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('reels')
                    ->nullOnDelete();

                $table->index(['reel_id', 'status']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'reel_id')) {
                $table->dropForeign(['reel_id']);
                $table->dropIndex(['reel_id', 'status']);
                $table->dropColumn('reel_id');
            }
        });
    }
};

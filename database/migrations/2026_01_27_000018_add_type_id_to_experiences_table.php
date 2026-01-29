<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (!Schema::hasColumn('experiences', 'type_id')) {
                $table->foreignId('type_id')->nullable()->constrained('experience_types')->nullOnDelete()->after('vendor_id');
                $table->index('type_id', 'idx_exp_type');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (Schema::hasColumn('experiences', 'type_id')) {
                $table->dropForeign(['type_id']);
                $table->dropIndex('idx_exp_type');
                $table->dropColumn('type_id');
            }
        });
    }
};

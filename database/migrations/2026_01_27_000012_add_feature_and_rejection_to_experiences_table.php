<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (!Schema::hasColumn('experiences', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            if (!Schema::hasColumn('experiences', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('is_featured');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        Schema::table('experiences', function (Blueprint $table) {
            if (Schema::hasColumn('experiences', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
            if (Schema::hasColumn('experiences', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
        });
    }
};

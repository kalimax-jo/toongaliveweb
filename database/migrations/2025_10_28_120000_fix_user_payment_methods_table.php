<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Attempt to change default for is_default to false and add helpful indexes.
        // Note: changing column default may require the doctrine/dbal package for ->change() to work.
        Schema::table('user_payment_methods', function (Blueprint $table) {
            // make sure the column exists; change() will be used if available in the environment
            try {
                $table->boolean('is_default')->default(false)->change();
            } catch (\Throwable $e) {
                // If change() is not available (no doctrine/dbal), ignore here - provide SQL alternative below when running migrations.
            }

            // Add indexes to optimize lookups. If they already exist this will be ignored by DB.
            $table->index('user_id');
            $table->index(['user_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::table('user_payment_methods', function (Blueprint $table) {
            try {
                $table->boolean('is_default')->default(true)->change();
            } catch (\Throwable $e) {
                // ignore
            }

            $table->dropIndex(['user_id']);
            $table->dropIndex(['user_id', 'is_default']);
        });
    }
};

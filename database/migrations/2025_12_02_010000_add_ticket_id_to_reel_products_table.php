<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reel_products', function (Blueprint $table) {
            if (!Schema::hasColumn('reel_products', 'ticket_id')) {
                $table->foreignId('ticket_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('tickets')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('reel_products', function (Blueprint $table) {
            if (Schema::hasColumn('reel_products', 'ticket_id')) {
                $table->dropForeign(['ticket_id']);
                $table->dropColumn('ticket_id');
            }
        });
    }
};

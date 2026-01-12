<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'ticket_class')) {
                $table->string('ticket_class', 50)->default('standard')->after('ticket_type');
            }
            if (!Schema::hasColumn('tickets', 'seat_mode')) {
                $table->string('seat_mode', 20)->default('ga')->after('ticket_class'); // ga or seatmap
            }
            if (!Schema::hasColumn('tickets', 'fee')) {
                $table->decimal('fee', 12, 2)->default(0)->after('price');
            }
        });

        if (!Schema::hasTable('ticket_seats')) {
            Schema::create('ticket_seats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
                $table->string('seat_label', 100);
                $table->string('seat_class', 50)->nullable();
                $table->decimal('seat_price', 12, 2)->nullable();
                $table->string('zone', 100)->nullable();
                $table->string('row', 50)->nullable();
                $table->boolean('is_reserved')->default(false);
                $table->timestamp('reserved_until')->nullable();
                $table->boolean('is_sold')->default(false);
                $table->unsignedBigInteger('order_item_id')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->unique(['ticket_id', 'seat_label']);
                $table->index(['ticket_id', 'is_sold']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'ticket_class')) {
                $table->dropColumn('ticket_class');
            }
            if (Schema::hasColumn('tickets', 'seat_mode')) {
                $table->dropColumn('seat_mode');
            }
            if (Schema::hasColumn('tickets', 'fee')) {
                $table->dropColumn('fee');
            }
        });

        Schema::dropIfExists('ticket_seats');
    }
};

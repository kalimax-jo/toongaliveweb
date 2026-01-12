<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ticket_seats', function (Blueprint $table) {
            if (!Schema::hasColumn('ticket_seats', 'seat_class')) {
                $table->string('seat_class', 50)->nullable()->after('seat_label');
            }
            if (!Schema::hasColumn('ticket_seats', 'seat_price')) {
                $table->decimal('seat_price', 12, 2)->nullable()->after('seat_class');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ticket_seats', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_seats', 'seat_price')) {
                $table->dropColumn('seat_price');
            }
            if (Schema::hasColumn('ticket_seats', 'seat_class')) {
                $table->dropColumn('seat_class');
            }
        });
    }
};

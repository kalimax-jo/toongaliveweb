<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sales_tickets')) {
            return;
        }

        Schema::table('sales_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_tickets', 'ticket_number')) {
                $table->string('ticket_number')->nullable()->after('id');
                $table->unique('ticket_number');
            }
        });

        $tickets = DB::table('sales_tickets')
            ->whereNull('ticket_number')
            ->orderBy('id')
            ->get(['id', 'requester_type']);

        foreach ($tickets as $ticket) {
            $prefix = match (strtolower($ticket->requester_type ?? '')) {
                'vendor' => 'ISSUE/VENDOR',
                'partner' => 'ISSUE/PARTNER',
                'client' => 'ISSUE/CLIENT',
                'admin' => 'ISSUE/ADMIN',
                default => 'ISSUE/SALE',
            };
            DB::table('sales_tickets')
                ->where('id', $ticket->id)
                ->update([
                    'ticket_number' => sprintf('%s/%02d', $prefix, $ticket->id),
                ]);
        }

        Schema::table('sales_tickets', function (Blueprint $table) {
            $table->string('ticket_number')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('sales_tickets')) {
            return;
        }

        Schema::table('sales_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('sales_tickets', 'ticket_number')) {
                $table->dropUnique(['ticket_number']);
                $table->dropColumn('ticket_number');
            }
        });
    }
};

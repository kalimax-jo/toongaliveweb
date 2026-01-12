<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_request_status')) {
                $table->string('delivery_request_status')->default('none')->after('pickup_status');
            }
            if (!Schema::hasColumn('orders', 'delivery_requested_at')) {
                $table->timestamp('delivery_requested_at')->nullable()->after('delivery_request_status');
            }
            if (!Schema::hasColumn('orders', 'delivery_requested_by')) {
                $table->unsignedBigInteger('delivery_requested_by')->nullable()->after('delivery_requested_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_request_note')) {
                $table->text('delivery_request_note')->nullable()->after('delivery_requested_by');
            }
            if (!Schema::hasColumn('orders', 'delivery_approved_at')) {
                $table->timestamp('delivery_approved_at')->nullable()->after('delivery_request_note');
            }
            if (!Schema::hasColumn('orders', 'delivery_approved_by')) {
                $table->unsignedBigInteger('delivery_approved_by')->nullable()->after('delivery_approved_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_rejected_at')) {
                $table->timestamp('delivery_rejected_at')->nullable()->after('delivery_approved_by');
            }
            if (!Schema::hasColumn('orders', 'delivery_rejected_by')) {
                $table->unsignedBigInteger('delivery_rejected_by')->nullable()->after('delivery_rejected_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_assigned_at')) {
                $table->timestamp('delivery_assigned_at')->nullable()->after('driver_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_assigned_at')) {
                $table->dropColumn('delivery_assigned_at');
            }
            if (Schema::hasColumn('orders', 'delivery_rejected_by')) {
                $table->dropColumn('delivery_rejected_by');
            }
            if (Schema::hasColumn('orders', 'delivery_rejected_at')) {
                $table->dropColumn('delivery_rejected_at');
            }
            if (Schema::hasColumn('orders', 'delivery_approved_by')) {
                $table->dropColumn('delivery_approved_by');
            }
            if (Schema::hasColumn('orders', 'delivery_approved_at')) {
                $table->dropColumn('delivery_approved_at');
            }
            if (Schema::hasColumn('orders', 'delivery_request_note')) {
                $table->dropColumn('delivery_request_note');
            }
            if (Schema::hasColumn('orders', 'delivery_requested_by')) {
                $table->dropColumn('delivery_requested_by');
            }
            if (Schema::hasColumn('orders', 'delivery_requested_at')) {
                $table->dropColumn('delivery_requested_at');
            }
            if (Schema::hasColumn('orders', 'delivery_request_status')) {
                $table->dropColumn('delivery_request_status');
            }
        });
    }
};

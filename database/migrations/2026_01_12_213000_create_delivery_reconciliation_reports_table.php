<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_reconciliation_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->string('generated_role')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('period_label')->nullable();
            $table->integer('deliveries_count')->default(0);
            $table->decimal('bonus_total', 12, 2)->default(0);
            $table->decimal('pay_total', 12, 2)->default(0);
            $table->decimal('total_earned', 12, 2)->default(0);
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_reconciliation_reports');
    }
};

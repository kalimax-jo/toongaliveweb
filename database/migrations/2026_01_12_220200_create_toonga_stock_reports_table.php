<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toonga_stock_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->string('generated_role')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('period_label')->nullable();
            $table->integer('items_count')->default(0);
            $table->integer('total_in')->default(0);
            $table->integer('total_out')->default(0);
            $table->integer('total_remaining')->default(0);
            $table->decimal('total_value_in', 12, 2)->default(0);
            $table->decimal('total_value_out', 12, 2)->default(0);
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toonga_stock_reports');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toonga_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->string('type');
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->string('order_number')->nullable();
            $table->string('destination')->nullable();
            $table->string('notes')->nullable();
            $table->dateTime('recorded_at')->nullable();
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->string('performed_role')->nullable();
            $table->timestamps();

            $table->index('item_id');
            $table->index('type');
            $table->index('recorded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toonga_stock_movements');
    }
};

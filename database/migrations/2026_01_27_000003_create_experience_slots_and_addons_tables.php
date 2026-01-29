<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->integer('capacity_total');
            $table->integer('capacity_booked')->default(0);
            $table->decimal('price_override', 12, 2)->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();

            $table->index(['experience_id', 'start_at'], 'idx_slots_exp_time');
            $table->index(['status', 'start_at'], 'idx_slots_status_time');
        });

        Schema::create('experience_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->integer('max_qty')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['experience_id', 'active'], 'idx_addons_exp_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_addons');
        Schema::dropIfExists('experience_slots');
    }
};

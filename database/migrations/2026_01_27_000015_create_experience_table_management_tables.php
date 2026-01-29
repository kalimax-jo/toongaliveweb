<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_venues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->string('name');
            $table->string('address');
            $table->string('city');
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'active']);
        });

        Schema::create('experience_venue_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->foreignId('venue_id')->nullable()->constrained('experience_venues')->onDelete('set null');
            $table->string('table_code');
            $table->string('name');
            $table->string('zone')->nullable();
            $table->integer('min_capacity');
            $table->integer('max_capacity');
            $table->boolean('active')->default(true);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();

            $table->unique(['vendor_id', 'table_code'], 'uq_exp_table_code_per_vendor');
            $table->index(['vendor_id', 'active']);
            $table->index(['venue_id', 'active']);
        });

        Schema::create('experience_slot_table_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')->constrained('experience_slots')->onDelete('cascade');
            $table->foreignId('table_id')->constrained('experience_venue_tables')->onDelete('cascade');
            $table->boolean('available')->default(true);
            $table->timestamps();

            $table->unique(['slot_id', 'table_id'], 'uq_slot_table_inventory');
            $table->index(['slot_id', 'table_id']);
        });

        Schema::create('experience_table_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')->constrained('experience_slots')->onDelete('cascade');
            $table->foreignId('table_id')->constrained('experience_venue_tables')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained('experience_bookings')->onDelete('set null');
            $table->enum('status', ['held', 'expired', 'converted', 'released'])->default('held');
            $table->dateTime('expires_at');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['slot_id', 'expires_at']);
            $table->index(['table_id', 'status']);
        });

        Schema::create('experience_booking_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('experience_bookings')->onDelete('cascade');
            $table->foreignId('slot_id')->constrained('experience_slots')->onDelete('cascade');
            $table->foreignId('table_id')->constrained('experience_venue_tables')->onDelete('cascade');
            $table->integer('guests_count');
            $table->foreignId('assigned_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['paid', 'used', 'cancelled'])->default('paid');
            $table->timestamps();

            $table->unique(['slot_id', 'table_id'], 'uq_booking_table_slot_table');
            $table->unique('booking_id', 'uq_booking_table_booking');
            $table->index(['slot_id', 'table_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_booking_tables');
        Schema::dropIfExists('experience_table_holds');
        Schema::dropIfExists('experience_slot_table_inventory');
        Schema::dropIfExists('experience_venue_tables');
        Schema::dropIfExists('experience_venues');
    }
};

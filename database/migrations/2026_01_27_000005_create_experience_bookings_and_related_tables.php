<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->foreignId('experience_id')->constrained('experiences')->onDelete('cascade');
            $table->foreignId('slot_id')->constrained('experience_slots')->onDelete('cascade');
            $table->integer('guests_count');
            $table->text('notes')->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('addons_total', 12, 2)->default(0);
            $table->decimal('fees_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->enum('status', ['pending', 'paid', 'cancelled', 'used', 'expired', 'refunded'])->default('pending');
            $table->json('policy_snapshot_json');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            $table->index('user_id', 'idx_booking_user');
            $table->index('vendor_id', 'idx_booking_vendor');
            $table->index('slot_id', 'idx_booking_slot');
            $table->index('status', 'idx_booking_status');
        });

        Schema::create('experience_booking_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('experience_bookings')->onDelete('cascade');
            $table->foreignId('addon_id')->constrained('experience_addons')->onDelete('restrict');
            $table->integer('qty');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('line_total', 12, 2);
            $table->timestamps();

            $table->index('booking_id', 'idx_ba_booking');
        });

        Schema::create('experience_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('experience_bookings')->onDelete('cascade');
            $table->enum('provider', ['momo', 'card', 'wallet']);
            $table->string('provider_reference')->unique();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('RWF');
            $table->enum('status', ['initiated', 'success', 'failed', 'reversed'])->default('initiated');
            $table->json('callback_payload_json')->nullable();
            $table->timestamps();

            $table->unique('provider_reference', 'uq_provider_reference');
            $table->index('booking_id', 'idx_pay_booking');
            $table->index('status', 'idx_pay_status');
        });

        Schema::create('experience_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('experience_bookings')->onDelete('cascade');
            $table->string('qr_token')->unique();
            $table->enum('status', ['valid', 'used', 'void'])->default('valid');
            $table->foreignId('validated_by_vendor_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            $table->unique('booking_id', 'uq_ticket_booking');
            $table->unique('qr_token', 'uq_ticket_token');
            $table->index('status', 'idx_ticket_status');
        });

        Schema::create('experience_slot_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')->constrained('experience_slots')->onDelete('cascade');
            $table->foreignId('booking_id')->constrained('experience_bookings')->onDelete('cascade');
            $table->integer('qty');
            $table->dateTime('expires_at');
            $table->enum('status', ['active', 'released', 'converted'])->default('active');
            $table->timestamps();

            $table->index(['slot_id', 'status'], 'idx_hold_slot_status');
            $table->index('expires_at', 'idx_hold_expires');
        });

        Schema::create('experience_booking_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('experience_bookings')->onDelete('cascade');
            $table->string('old_status');
            $table->string('new_status');
            $table->text('reason')->nullable();
            $table->json('meta_json')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_booking_status_logs');
        Schema::dropIfExists('experience_slot_holds');
        Schema::dropIfExists('experience_tickets');
        Schema::dropIfExists('experience_payments');
        Schema::dropIfExists('experience_booking_addons');
        Schema::dropIfExists('experience_bookings');
    }
};

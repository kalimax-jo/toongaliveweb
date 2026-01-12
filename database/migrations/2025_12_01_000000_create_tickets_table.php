<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('tickets')) {
            return;
        }

        Schema::create('tickets', function (Blueprint $table) {
            $table->id(); // ticket_id
            // Keep event reference nullable to avoid FK errors if events table/schema differ
            $table->unsignedBigInteger('event_id')->nullable();

            // Basic Ticket Info
            $table->string('ticket_name');
            $table->string('ticket_type', 50)->default('general');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('currency', 3)->default('RWF');
            $table->unsignedInteger('quantity_available')->nullable();
            $table->unsignedInteger('max_per_user')->nullable();

            // Event Date & Time
            $table->date('event_date')->nullable();
            $table->time('event_start_time')->nullable();
            $table->time('event_end_time')->nullable();
            $table->time('entry_start_time')->nullable();
            $table->time('entry_end_time')->nullable();

            // Location
            $table->string('venue_name')->nullable();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // VIP / Table Options
            $table->boolean('is_vip_table')->default(false);
            $table->string('table_number', 50)->nullable();
            $table->unsignedInteger('number_of_seats')->nullable();
            $table->boolean('includes_bottles')->default(false);
            $table->string('table_zone', 100)->nullable();

            // Perks / Benefits
            $table->json('perks')->nullable();

            // Security & Verification
            $table->string('qr_code')->nullable();
            $table->string('barcode')->nullable();
            $table->string('unique_ticket_code')->unique();
            $table->boolean('is_scanned')->default(false);
            $table->timestamp('scanned_at')->nullable();
            $table->foreignId('scanned_by')->nullable()->constrained('users')->nullOnDelete();

            // Buyer
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('buyer_name')->nullable();
            $table->string('buyer_phone', 30)->nullable();
            $table->string('buyer_email')->nullable();

            // Payment (MoMo)
            $table->string('payment_reference')->nullable()->index();
            $table->string('payment_status', 30)->default('pending');
            $table->string('payment_method', 50)->nullable();
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('commission_percentage', 5, 2)->nullable();
            $table->decimal('vendor_share', 12, 2)->nullable();
            $table->decimal('toonga_share', 12, 2)->nullable();

            // Miles System
            $table->unsignedInteger('miles_earned')->default(0);
            $table->decimal('miles_rate', 8, 4)->nullable();

            // Media
            $table->string('ticket_image')->nullable();
            $table->string('event_banner')->nullable();
            $table->string('event_video_url')->nullable();

            // Notifications
            $table->boolean('notify_event_update')->default(false);
            $table->boolean('notify_cancellation')->default(false);
            $table->boolean('notify_reminder_sent')->default(false);

            // Status & Control
            $table->string('status', 30)->default('draft');
            $table->boolean('is_refundable')->default(false);
            $table->text('refund_policy')->nullable();

            // Logs / audit
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

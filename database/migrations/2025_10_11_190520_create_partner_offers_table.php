<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partner_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('miles_required', 12, 2); // Miles needed to redeem
            $table->decimal('value', 12, 2); // Monetary value of the offer
            $table->integer('quantity_available')->nullable(); // null = unlimited
            $table->integer('quantity_redeemed')->default(0);
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->date('starts_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->json('terms_conditions')->nullable();
            $table->json('categories')->nullable(); // Which categories this offer applies to
            $table->timestamps();

            $table->index(['partner_id', 'status']);
            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_offers');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_momo_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('provider')->nullable(); // e.g., mtn, airtel
            $table->string('phone'); // msisdn
            $table->string('last4')->nullable();
            $table->boolean('is_default')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index('vendor_id');
            $table->index(['vendor_id','is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_momo_accounts');
    }
};


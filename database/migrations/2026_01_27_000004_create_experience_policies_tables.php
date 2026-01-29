<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('cancel_before_hours');
            $table->integer('refund_percent');
            $table->boolean('voucher_instead')->default(false);
            $table->integer('voucher_validity_days')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('experience_policy', function (Blueprint $table) {
            $table->foreignId('experience_id')->primary()->constrained('experiences')->onDelete('cascade');
            $table->foreignId('policy_id')->constrained('cancellation_policies')->onDelete('restrict');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_policy');
        Schema::dropIfExists('cancellation_policies');
    }
};

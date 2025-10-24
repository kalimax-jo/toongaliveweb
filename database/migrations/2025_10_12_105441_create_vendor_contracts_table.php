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
        Schema::create('vendor_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('contract_token')->unique(); // Unique token for contract link
            $table->enum('status', ['pending', 'viewed', 'terms_accepted', 'signed', 'uploaded', 'approved', 'rejected'])->default('pending');
            $table->text('contract_template')->nullable(); // Contract template content
            $table->string('generated_pdf_path')->nullable(); // Path to generated PDF
            $table->string('signed_pdf_path')->nullable(); // Path to signed PDF uploaded by vendor
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('contract_viewed_at')->nullable();
            $table->timestamp('contract_signed_at')->nullable();
            $table->timestamp('contract_uploaded_at')->nullable();
            $table->timestamp('contract_approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->text('rejection_reason')->nullable();
            $table->json('contract_data')->nullable(); // Store contract variables (vendor details, terms, etc.)
            $table->timestamp('expires_at')->nullable(); // Contract link expiration
            $table->timestamps();
            
            // Index for quick lookups
            $table->index(['contract_token', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_contracts');
    }
};

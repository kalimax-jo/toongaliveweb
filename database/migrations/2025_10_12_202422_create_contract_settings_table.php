<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contract_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default contract settings
        DB::table('contract_settings')->insert([
            [
                'key' => 'contract_title',
                'value' => 'VENDOR PARTNERSHIP AGREEMENT',
                'description' => 'Title displayed at the top of the contract',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'company_name',
                'value' => 'TOONGA',
                'description' => 'Company name for contracts',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'contract_introduction',
                'value' => 'This Partnership Agreement ("Agreement") is entered into between Toonga, a travel and lifestyle platform ("Company"), and the Vendor listed below. The Vendor agrees to provide products and/or services through the Toonga platform in accordance with the terms and conditions set forth in this Agreement.',
                'description' => 'Introduction paragraph for the contract',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'vendor_obligations',
                'value' => 'Provide accurate and up-to-date information about products and services
Honor all bookings and reservations made through the platform
Maintain quality standards consistent with the vendor\'s representations
Respond to customer inquiries and issues in a timely manner
Comply with all applicable laws, regulations, and industry standards
Provide excellent customer service to all Toonga customers
Notify Toonga immediately of any changes to business operations that may affect service delivery',
                'description' => 'List of vendor obligations (one per line)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'platform_responsibilities',
                'value' => 'Provide a reliable and secure booking platform
Process customer payments securely and efficiently
Provide marketing support to promote vendor services
Offer customer support for platform-related inquiries
Maintain platform security and data protection
Provide regular reporting on bookings and performance metrics',
                'description' => 'List of platform responsibilities (one per line)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'payment_terms',
                'value' => 'Commission payments will be made monthly via bank transfer or other agreed-upon method. The Vendor is responsible for providing accurate banking information and maintaining current contact details. Toonga reserves the right to withhold payments in case of disputed transactions, chargebacks, or suspected fraudulent activity until such matters are resolved.',
                'description' => 'Payment terms and conditions',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'termination_clause',
                'value' => 'Either party may terminate this Agreement with thirty (30) days written notice. Toonga may terminate immediately in case of breach of agreement terms, fraudulent activity, consistent poor customer service, or violation of applicable laws or regulations. Upon termination, all outstanding commissions will be paid according to the regular payment schedule.',
                'description' => 'Contract termination terms',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'contact_email',
                'value' => 'contracts@toonga.com',
                'description' => 'Contact email for contract questions',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_settings');
    }
};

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
        Schema::create('terms_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->text('setting_value')->nullable();
            $table->timestamps();
        });

        // Insert default terms settings
        DB::table('terms_settings')->insert([
            [
                'setting_key' => 'terms_title',
                'setting_value' => 'Partnership Terms & Conditions',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'terms_content',
                'setting_value' => '<h3>1. Partnership Agreement</h3>
<p>This agreement establishes a partnership between your business and Toonga for the purpose of providing products/services to our customers.</p>

<h3>2. Commission Structure</h3>
<p>Commission rates are as agreed and specified in your vendor profile. Payments will be made according to our standard payment schedule.</p>

<h3>3. Product/Service Standards</h3>
<p>All products and services must meet quality standards and comply with applicable regulations.</p>

<h3>4. Terms of Service</h3>
<p>By accepting these terms, you agree to provide excellent customer service and maintain professional standards.</p>

<h3>5. Payment Terms</h3>
<p>Payments will be processed according to our payment schedule. Commission rates are as specified in your vendor agreement.</p>

<h3>6. Termination</h3>
<p>Either party may terminate this agreement with appropriate notice as specified in the full contract.</p>',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'acceptance_text',
                'setting_value' => 'I have read, understood, and agree to the terms and conditions outlined above.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'terms_version',
                'setting_value' => '1.0',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'effective_date',
                'setting_value' => now()->format('Y-m-d'),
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
        Schema::dropIfExists('terms_settings');
    }
};

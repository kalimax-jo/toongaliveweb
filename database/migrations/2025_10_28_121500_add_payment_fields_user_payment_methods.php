<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_payment_methods', function (Blueprint $table) {
            // card expiry
            $table->string('expiry_month', 2)->nullable()->after('brand');
            $table->string('expiry_year', 4)->nullable()->after('expiry_month');

            // tokenized card or gateway token (recommended for PCI)
            $table->string('token')->nullable()->after('expiry_year');

            // masked representation (e.g. **** **** **** 4242)
            $table->string('masked')->nullable()->after('token');

            // bank specific code (optional)
            $table->string('bank_code')->nullable()->after('masked');

            // country or currency context
            $table->string('country')->nullable()->after('bank_code');
        });
    }

    public function down(): void
    {
        Schema::table('user_payment_methods', function (Blueprint $table) {
            $table->dropColumn(['expiry_month','expiry_year','token','masked','bank_code','country']);
        });
    }
};

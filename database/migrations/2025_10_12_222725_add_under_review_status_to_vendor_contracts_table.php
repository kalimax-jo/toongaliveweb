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
        if (DB::getDriverName() === 'sqlite') {
            return;
        }
        // Update the ENUM column to include 'under_review'
        DB::statement("ALTER TABLE vendor_contracts MODIFY COLUMN status ENUM('pending', 'viewed', 'terms_accepted', 'signed', 'uploaded', 'under_review', 'approved', 'rejected') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }
        // Revert back to original ENUM values
        DB::statement("ALTER TABLE vendor_contracts MODIFY COLUMN status ENUM('pending', 'viewed', 'terms_accepted', 'signed', 'uploaded', 'approved', 'rejected') DEFAULT 'pending'");
    }
};

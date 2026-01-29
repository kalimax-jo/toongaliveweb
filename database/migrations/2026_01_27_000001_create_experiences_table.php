<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->foreignId('type_id')->nullable()->constrained('experience_types')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->decimal('base_price', 12, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('location_name');
            $table->string('address');
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('cover_media_url', 2048)->nullable();
            $table->json('gallery_media_json')->nullable();
            $table->enum('status', ['draft', 'pending_approval', 'published', 'paused'])->default('draft');
            $table->timestamps();

            $table->index('vendor_id', 'idx_exp_vendor');
            $table->index('type_id', 'idx_exp_type');
            $table->index('status', 'idx_exp_status');
            $table->index('location_name', 'idx_exp_location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};

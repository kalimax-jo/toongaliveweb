<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_profiles')) {
            return;
        }

        Schema::create('restaurant_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('policies')->nullable();
            $table->string('map_image_url')->nullable();
            $table->json('gallery')->nullable();
            $table->json('menu')->nullable();
            $table->json('services')->nullable();
            $table->json('layout')->nullable();
            $table->timestamps();

            $table->unique('vendor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_profiles');
    }
};

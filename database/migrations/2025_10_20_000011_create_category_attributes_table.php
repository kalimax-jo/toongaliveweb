<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::dropIfExists('category_attributes');
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->nullable()->constrained('subcategories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug');
            $table->enum('input_type', ['text', 'select', 'checkbox', 'radio', 'range'])->default('text');
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_filterable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('category_attributes', function (Blueprint $table) {
            $table->unique(['slug', 'category_id', 'subcategory_id'], 'category_attributes_slug_category_subcategory_unique');
        });
    }

    public function down(): void {
        Schema::dropIfExists('category_attributes');
    }
};

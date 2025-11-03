<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            // Attribute definitions now live in category_attributes
            $table->foreignId('attribute_id')->constrained('category_attributes')->onDelete('cascade');
            // For options, store referenced option id if applicable
            $table->unsignedBigInteger('attribute_option_id')->nullable();
            $table->string('value')->nullable()->comment('Canonical stored value (stringified)');
            $table->json('value_json')->nullable()->comment('Structured value for complex types (range, object, array)');
            $table->timestamps();

            $table->index(['product_id', 'attribute_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_attribute_values');
    }
};

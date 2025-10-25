<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('product_attribute_values')) {
            return; // Table already exists from earlier migration; skip
        }

        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('attribute_id')->nullable()->index();
            $table->unsignedBigInteger('attribute_option_id')->nullable()->index();
            $table->text('value')->nullable();
            $table->timestamps();

            // Optional foreign keys commented out to avoid migration ordering problems
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            // $table->foreign('attribute_id')->references('id')->on('attributes')->onDelete('set null');
            // $table->foreign('attribute_option_id')->references('id')->on('attribute_options')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_attribute_values');
    }
};

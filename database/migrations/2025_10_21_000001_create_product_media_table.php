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
        Schema::create('product_media', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id')->index();
            $table->enum('media_type', ['image', 'video', 'youtube', 'gdrive']);
            $table->string('file_path', 255)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->string('thumbnail_url', 500)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            // foreign key (if products table exists)
            if (Schema::hasTable('products')) {
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_media');
    }
};

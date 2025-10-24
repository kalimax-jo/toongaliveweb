<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vendor_id')->index();
            $table->string('title')->nullable();
            $table->enum('video_type', ['youtube', 'gdrive', 'local'])->default('youtube');
            $table->text('video_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->unsignedBigInteger('linked_product_id')->nullable()->index();
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('saves_count')->default(0);
            $table->timestamps();

            if (Schema::hasTable('users')) {
                $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            }
            if (Schema::hasTable('products')) {
                $table->foreign('linked_product_id')->references('id')->on('products')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::dropIfExists('reels');
    }
};

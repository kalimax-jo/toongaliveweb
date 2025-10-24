<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reel_saves', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('reel_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->timestamps();

            if (Schema::hasTable('reels')) {
                $table->foreign('reel_id')->references('id')->on('reels')->onDelete('cascade');
            }
            if (Schema::hasTable('users')) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }

            $table->unique(['reel_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reel_saves');
    }
};

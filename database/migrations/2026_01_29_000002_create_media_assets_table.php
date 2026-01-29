<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->enum('type', ['image', 'video']);
            $table->string('disk')->default('public');
            $table->string('path', 1024);
            $table->string('url', 2048);
            $table->string('mime_type', 255);
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->enum('visibility', ['public', 'admin', 'vendor', 'sales', 'private'])->default('private');
            $table->json('scopes_json')->nullable();
            $table->unsignedBigInteger('uploader_user_id')->nullable();
            $table->string('uploader_role', 50)->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'visibility'], 'idx_media_type_visibility');
            $table->index(['uploader_user_id', 'uploader_role'], 'idx_media_uploader');
            $table->index(['vendor_id'], 'idx_media_vendor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};

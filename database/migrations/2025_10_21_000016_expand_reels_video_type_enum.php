<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Add tiktok and link to the allowed video_type enum values
        DB::statement("ALTER TABLE `reels` MODIFY `video_type` ENUM('youtube','gdrive','local','tiktok','link') NOT NULL DEFAULT 'youtube'");
    }

    public function down()
    {
        // revert to original set (youtube, gdrive, local)
        DB::statement("ALTER TABLE `reels` MODIFY `video_type` ENUM('youtube','gdrive','local') NOT NULL DEFAULT 'youtube'");
    }
};

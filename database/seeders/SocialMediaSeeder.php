<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SocialMedia;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            ['name' => 'Facebook', 'key' => 'facebook', 'url' => 'https://facebook.com', 'is_active' => true],
            ['name' => 'Instagram', 'key' => 'instagram', 'url' => 'https://instagram.com', 'is_active' => true],
            ['name' => 'Twitter', 'key' => 'twitter', 'url' => 'https://twitter.com', 'is_active' => true],
            ['name' => 'YouTube', 'key' => 'youtube', 'url' => 'https://youtube.com', 'is_active' => true],
            ['name' => 'TikTok', 'key' => 'tiktok', 'url' => 'https://tiktok.com', 'is_active' => true],
        ];

        foreach ($platforms as $p) {
            SocialMedia::updateOrCreate(['key' => $p['key']], $p);
        }
    }
}

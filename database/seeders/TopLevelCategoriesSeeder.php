<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopLevelCategoriesSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $rows = [
            ['name' => 'Travel', 'slug' => 'travel', 'color' => '#3B82F6', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cars', 'slug' => 'cars', 'color' => '#F59E0B', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Electronics', 'slug' => 'electronics', 'color' => '#10B981', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Beverage', 'slug' => 'beverage', 'color' => '#EF4444', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Houses', 'slug' => 'houses', 'color' => '#8B5CF6', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Night Life', 'slug' => 'nightlife', 'color' => '#EC4899', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('top_level_categories')->insert($rows);
    }
}

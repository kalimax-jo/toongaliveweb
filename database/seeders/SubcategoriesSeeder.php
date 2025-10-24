<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubcategoriesSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        // Map top-level slugs to their IDs
        $map = DB::table('categories')->pluck('id', 'slug')->toArray();

        $rows = [];
        if (isset($map['travel'])) {
            $rows[] = ['category_id' => $map['travel'], 'name' => 'Flights', 'slug' => 'flights', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['category_id' => $map['travel'], 'name' => 'Hotels', 'slug' => 'hotels', 'created_at' => $now, 'updated_at' => $now];
        }
        if (isset($map['cars'])) {
            $rows[] = ['category_id' => $map['cars'], 'name' => 'Rent', 'slug' => 'rent', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['category_id' => $map['cars'], 'name' => 'Buy', 'slug' => 'buy', 'created_at' => $now, 'updated_at' => $now];
        }
        if (isset($map['houses'])) {
            $rows[] = ['category_id' => $map['houses'], 'name' => 'Rent', 'slug' => 'rent', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['category_id' => $map['houses'], 'name' => 'Sale', 'slug' => 'sale', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['category_id' => $map['houses'], 'name' => 'Furniture', 'slug' => 'furniture', 'created_at' => $now, 'updated_at' => $now];
        }

        if (! empty($rows)) {
            DB::table('subcategories')->insert($rows);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributesSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $map = DB::table('subcategories')->pluck('id', 'slug')->toArray();

        $rows = [];
        // Furniture rooms example (assuming furniture slug exists)
        if (isset($map['furniture'])) {
            $rows[] = ['subcategory_id' => $map['furniture'], 'name' => 'Bedroom', 'type' => 'room', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['subcategory_id' => $map['furniture'], 'name' => 'Living Room', 'type' => 'room', 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['subcategory_id' => $map['furniture'], 'name' => 'Kitchen', 'type' => 'room', 'created_at' => $now, 'updated_at' => $now];
        }

        // Car Rent example
        if (isset($map['rent'])) {
            // Note: 'rent' slug exists in multiple top-level categories (cars, houses). We will try to associate to cars where possible.
            $carsSubcats = DB::table('subcategories')->where('slug', 'rent')->pluck('id')->toArray();
            foreach ($carsSubcats as $id) {
                $rows[] = ['subcategory_id' => $id, 'name' => 'SUV', 'type' => 'car_type', 'created_at' => $now, 'updated_at' => $now];
                $rows[] = ['subcategory_id' => $id, 'name' => 'Sedan', 'type' => 'car_type', 'created_at' => $now, 'updated_at' => $now];
            }
        }

        // Car Buy example
        $buySubcats = DB::table('subcategories')->where('slug', 'buy')->pluck('id')->toArray();
        foreach ($buySubcats as $id) {
            $rows[] = ['subcategory_id' => $id, 'name' => 'Used', 'type' => 'condition', 'created_at' => $now, 'updated_at' => $now];
        }

        if (! empty($rows)) {
            DB::table('attributes')->insert($rows);
        }
    }
}

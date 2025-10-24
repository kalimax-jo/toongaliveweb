<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;

class TestProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create a category if none exists
        $category = Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'Test Category',
                'slug' => 'test-category',
                'description' => 'A test category for products',
            ]);
        }
        
        // Create a vendor if none exists
        $vendor = Vendor::first();
        if (!$vendor) {
            $vendor = Vendor::create([
                'business_name' => 'Test Vendor',
                'email' => 'vendor@example.com',
                'phone' => '1234567890',
                'status' => 'active',
            ]);
        }
        
        // Create a test product
        Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'description' => 'This is a test product',
            'price' => 100,
            'quantity' => 10,
            'status' => 1, // 1 for active
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'featured' => true,
        ]);
        
        // Create another test product
        Product::create([
            'name' => 'Second Test Product',
            'slug' => 'second-test-product',
            'description' => 'This is another test product',
            'price' => 200,
            'sale_price' => 150,
            'quantity' => 5,
            'status' => 1, // 1 for active
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'featured' => false,
        ]);
    }
}
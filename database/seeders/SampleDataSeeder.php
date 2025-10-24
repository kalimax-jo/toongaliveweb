<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Create sample users
        $users = [];
        for ($i = 1; $i <= 10; $i++) {
            $email = "user{$i}@toonga.com";
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => "User {$i}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'created_at' => now()->subDays(rand(1, 30)),
                ]
            );
            $users[] = $user;
        }

        $categories = Category::all();

        // Create sample vendors
        $vendors = [];
        foreach ($categories as $category) {
            for ($i = 1; $i <= 3; $i++) {
                $email = strtolower($category->name) . ".vendor{$i}@toonga.com";
                $vendor = Vendor::firstOrCreate(
                    ['email' => $email],
                    [
                        'category_id' => $category->id,
                        'business_name' => ucfirst($category->name) . " Vendor {$i}",
                        'contact_name' => "Contact Person {$i}",
                        'phone' => '+234' . rand(7000000000, 9999999999),
                        'address' => "123 {$category->name} Street, Lagos, Nigeria",
                        'description' => "Leading {$category->name} provider in Nigeria offering quality services and products",
                        'website' => "https://www." . strtolower($category->name) . "vendor{$i}.com",
                        'commission_rate' => $category->default_commission_rate,
                        'bank_details' => json_encode([
                            'bank_name' => 'Access Bank',
                            'account_number' => rand(1000000000, 9999999999),
                            'account_name' => ucfirst($category->name) . " Vendor {$i}",
                            'sort_code' => '044150149'
                        ]),
                        'status' => $i <= 2 ? 'approved' : 'pending',
                        'total_sales' => $i <= 2 ? rand(100000, 1000000) : 0,
                        'total_commission' => $i <= 2 ? rand(10000, 100000) : 0,
                        'approved_at' => $i <= 2 ? now()->subDays(rand(1, 10)) : null,
                        'created_at' => now()->subDays(rand(1, 15)),
                    ]
                );
                $vendors[] = $vendor;
            }
        }

        // Create sample products
        $products = [];
        foreach ($vendors as $vendor) {
            if ($vendor->status === 'approved') {
                // Load the category relationship
                $vendor->load('category');
                
                for ($i = 1; $i <= rand(2, 5); $i++) {
                    // Determine per-product reward values using the vendor category default
                    $defaultReward = $vendor->category->default_reward_type;
                    $generatedRewardAmount = rand(10, 100);

                    $attrs = [
                        'vendor_id' => $vendor->id,
                        'category_id' => $vendor->category_id,
                        'name' => $vendor->category->name . " Product {$i}",
                        'slug' => strtolower($vendor->category->name) . "-product-{$i}-" . rand(1000, 9999),
                        'description' => "High quality {$vendor->category->name} product with excellent features and great value for money",
                        'short_description' => "Quality {$vendor->category->name} product",
                        'sku' => strtoupper($vendor->category->slug) . '-' . rand(1000, 9999),
                        'price' => rand(5000, 50000), // Nigerian Naira
                        'stock_quantity' => rand(10, 100),
                        'status' => rand(0, 1) ? 'approved' : 'pending',
                        'is_featured' => rand(0, 3) == 0, // 25% chance to be featured
                        'rating' => rand(35, 50) / 10, // 3.5 to 5.0 rating
                        'reviews_count' => rand(0, 50),
                        'views_count' => rand(10, 1000),
                        'approved_at' => rand(0, 1) ? now()->subDays(rand(1, 5)) : null,
                        'created_at' => now()->subDays(rand(1, 10)),
                    ];

                    // Map legacy default into the explicit flags/values we now use
                    if ($defaultReward === 'cashback') {
                        $attrs['can_have_cashback'] = true;
                        $attrs['cashback_percentage'] = $generatedRewardAmount;
                    } elseif ($defaultReward === 'miles') {
                        $attrs['can_have_miles'] = true;
                        // Per-product miles amounts are not persisted; system uses global conversion.
                    }

                    $product = Product::create($attrs);

                    // Save product model plus the reward metadata (used later for creating orders)
                    $products[] = [
                        'model' => $product,
                        'reward_type' => $defaultReward,
                        'reward_amount' => $generatedRewardAmount,
                    ];
                }
            }
        }

        // Create sample orders
        // $products now contains arrays with ['model', 'reward_type', 'reward_amount'] for created rows
        $activeProducts = collect($products)->filter(function ($p) {
            return isset($p['model']) && $p['model']->status === 'approved';
        });
        foreach ($users as $user) {
            if (rand(0, 1)) { // 50% chance each user has orders
                for ($i = 1; $i <= rand(1, 3); $i++) {
                        if ($activeProducts->count() > 0) {
                        $productEntry = $activeProducts->random();
                        $product = $productEntry['model'];
                        $rewardType = $productEntry['reward_type'] ?? null;
                        $rewardAmount = $productEntry['reward_amount'] ?? null;
                        $quantity = rand(1, 3);
                        $subtotal = $product->price * $quantity;
                        $tax = $subtotal * 0.075; // 7.5% VAT
                        $shipping = rand(500, 2000); // Shipping cost
                        $total = $subtotal + $tax + $shipping;
                        $commissionRate = $product->category->default_commission_rate;
                        $commissionAmount = $subtotal * ($commissionRate / 100);

                        Order::create([
                            'user_id' => $user->id,
                            'vendor_id' => $product->vendor_id,
                            'category_id' => $product->category_id,
                            'order_number' => 'TNG-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                            'subtotal' => $subtotal,
                            'tax_amount' => $tax,
                            'shipping_amount' => $shipping,
                            'discount_amount' => 0,
                            'total_amount' => $total,
                            'commission_rate' => $commissionRate,
                            'commission_amount' => $commissionAmount,
                            'vendor_amount' => $subtotal - $commissionAmount,
                            'toonga_amount' => $commissionAmount,
                            // Orders still keep reward_type/amount fields in schema; set them using the product entry rewards
                            'reward_type' => $rewardType ?? $product->category->default_reward_type,
                            'reward_amount' => ($rewardAmount !== null ? $rewardAmount * $quantity : 0),
                            'status' => ['pending', 'confirmed', 'delivered', 'cancelled'][rand(0, 3)],
                            'payment_status' => ['pending', 'paid', 'failed'][rand(0, 2)],
                            'payment_method' => ['card', 'bank_transfer', 'ussd'][rand(0, 2)],
                            'billing_address' => json_encode([
                                'name' => $user->name,
                                'address' => rand(1, 999) . " Sample Street",
                                'city' => 'Lagos',
                                'state' => 'Lagos',
                                'country' => 'Nigeria'
                            ]),
                            'shipping_address' => json_encode([
                                'name' => $user->name,
                                'address' => rand(1, 999) . " Sample Street",
                                'city' => 'Lagos',
                                'state' => 'Lagos',
                                'country' => 'Nigeria'
                            ]),
                            'created_at' => now()->subDays(rand(1, 20)),
                        ]);
                    }
                }
            }
        }

        $this->command->info('Sample data created successfully!');
    }
}
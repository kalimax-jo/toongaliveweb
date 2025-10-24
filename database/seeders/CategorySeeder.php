<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Travel',
                'slug' => 'travel',
                'description' => 'Hotels, flights, tours & experiences',
                'color' => '#0EA5E9',
                'icon' => 'MapIcon',
                'default_commission_rate' => 12.00,
                'default_reward_type' => 'miles',
                'is_active' => true,
                'sort_order' => 1,
                'settings' => [
                    'featured_image' => null,
                    'banner_text' => 'Explore the world with Toonga Travel',
                    'meta_description' => 'Book hotels, flights, and experiences with Toonga'
                ]
            ],
            [
                'name' => 'Cars',
                'slug' => 'cars',
                'description' => 'Vehicle sales, rentals & services',
                'color' => '#4B5563',
                'icon' => 'TruckIcon',
                'default_commission_rate' => 8.00,
                'default_reward_type' => 'cashback',
                'is_active' => true,
                'sort_order' => 2,
                'settings' => [
                    'featured_image' => null,
                    'banner_text' => 'Find your perfect ride with Toonga Cars',
                    'meta_description' => 'Buy, rent, and service vehicles through Toonga'
                ]
            ],
            [
                'name' => 'Beverage',
                'slug' => 'beverage',
                'description' => 'Wines, spirits & premium drinks',
                'color' => '#DC2626',
                'icon' => 'BeakerIcon',
                'default_commission_rate' => 15.00,
                'default_reward_type' => 'miles',
                'is_active' => true,
                'sort_order' => 3,
                'settings' => [
                    'featured_image' => null,
                    'banner_text' => 'Discover premium beverages with Toonga',
                    'meta_description' => 'Premium wines, spirits, and beverages at Toonga'
                ]
            ],
            [
                'name' => 'Houses',
                'slug' => 'houses',
                'description' => 'Real estate & property services',
                'color' => '#D97706',
                'icon' => 'HomeIcon',
                'default_commission_rate' => 5.00,
                'default_reward_type' => 'cashback',
                'is_active' => true,
                'sort_order' => 4,
                'settings' => [
                    'featured_image' => null,
                    'banner_text' => 'Find your dream home with Toonga',
                    'meta_description' => 'Real estate and property services through Toonga'
                ]
            ],
            [
                'name' => 'Night Life',
                'slug' => 'night-life',
                'description' => 'Events, clubs & entertainment',
                'color' => '#7C3AED',
                'icon' => 'MusicalNoteIcon',
                'default_commission_rate' => 20.00,
                'default_reward_type' => 'miles',
                'is_active' => false, // Disabled by default as mentioned in requirements
                'sort_order' => 5,
                'settings' => [
                    'featured_image' => null,
                    'banner_text' => 'Experience the nightlife with Toonga',
                    'meta_description' => 'Events, clubs, and entertainment through Toonga',
                    'social_features' => true,
                    'reels_enabled' => true
                ]
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

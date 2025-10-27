<?php

require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Default settings for rewards
$defaultSettings = [
    'miles_conversion_rate' => '1000.00', // RWF 1000 = 1 mile
    'cashback_percentage' => '2.0', // Default cashback percentage
    'miles_to_currency_rate' => '10.00', // 1 mile = RWF 10
    'minimum_redemption_miles' => '100', // Minimum 100 miles to redeem
    'maximum_cashback_percentage' => '10.0',
    'partner_commission_rate' => '5.0',
    'vendor_commission_rate' => '3.0',
    'reward_expiry_days' => '365'
];

// Insert or update settings
foreach ($defaultSettings as $key => $value) {
    DB::table('settings')->updateOrInsert(
        ['key' => $key, 'category' => 'rewards'],
        [
            'value' => $value,
            'type' => 'number',
            'label' => ucwords(str_replace('_', ' ', $key)),
            'description' => "Default setting for $key",
            'is_public' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]
    );
}

echo "Settings added successfully!\n";

// Verify settings
$settings = DB::table('settings')->where('category', 'rewards')->get();
print_r($settings);
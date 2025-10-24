<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CREATING REALISTIC MILES TEST DATA ===\n\n";

// Helper function to create a unique batch ID
function generateBatchId($source, $date) {
    return $source . '_' . $date->format('Ymd_His') . '_' . uniqid();
}

// Current date (October 16, 2025)
$now = Carbon\Carbon::now();

echo "Current date: " . $now->format('Y-m-d H:i:s') . "\n\n";

// === USER 1: Test User ===
echo "1. Creating miles for Test User (ID: 1):\n";

$user1Transactions = [
    // Batch 1: Earned in August - expires in November (still good)
    [
        'earned_date' => $now->copy()->subMonths(2)->subDays(5), // August 11, 2025
        'expires_date' => $now->copy()->addDays(15), // October 31, 2025 (expires this month!)
        'amount' => 1000,
        'remaining' => 800, // 200 were used
        'description' => 'Purchase reward - Order #1001'
    ],
    
    // Batch 2: Earned in September - expires in December (good)
    [
        'earned_date' => $now->copy()->subMonth()->subDays(10), // September 6, 2025
        'expires_date' => $now->copy()->addMonth()->addDays(10), // November 26, 2025
        'amount' => 1500,
        'remaining' => 1500, // unused
        'description' => 'Purchase reward - Order #1002'
    ],
    
    // Batch 3: Earned in October - expires in January (newest)
    [
        'earned_date' => $now->copy()->subDays(5), // October 11, 2025
        'expires_date' => $now->copy()->addMonths(3), // January 16, 2026
        'amount' => 750,
        'remaining' => 750, // unused
        'description' => 'Purchase reward - Order #1003'
    ],
    
    // Batch 4: Earned today - expires in January (newest)
    [
        'earned_date' => $now->copy(), // October 16, 2025
        'expires_date' => $now->copy()->addMonths(3), // January 16, 2026
        'amount' => 500,
        'remaining' => 500, // unused
        'description' => 'Purchase reward - Order #1004'
    ]
];

$user1TotalMiles = 0;
$user1AvailableMiles = 0;
$user1UsedMiles = 0;

foreach ($user1Transactions as $index => $transaction) {
    $batchId = generateBatchId('purchase', $transaction['earned_date']);
    
    // Insert earned transaction
    DB::table('miles_transactions')->insert([
        'user_id' => 1,
        'batch_id' => $batchId,
        'type' => 'earned',
        'amount' => $transaction['amount'],
        'remaining_amount' => $transaction['remaining'],
        'balance_after' => 0, // Will calculate later
        'reference_type' => 'order',
        'reference_id' => 1001 + $index,
        'description' => $transaction['description'],
        'expires_at' => $transaction['expires_date']->format('Y-m-d'),
        'is_expired' => false,
        'created_at' => $transaction['earned_date'],
        'updated_at' => $transaction['earned_date']
    ]);
    
    $user1TotalMiles += $transaction['amount'];
    $user1AvailableMiles += $transaction['remaining'];
    $user1UsedMiles += ($transaction['amount'] - $transaction['remaining']);
    
    echo "  ✓ Batch " . ($index + 1) . ": {$transaction['amount']} miles (earned: " . 
         $transaction['earned_date']->format('M j') . ", expires: " . 
         $transaction['expires_date']->format('M j, Y') . ", remaining: {$transaction['remaining']})\n";
}

// Add redemption transaction for User 1 (showing FIFO usage)
if ($user1UsedMiles > 0) {
    $redemptionDate = $now->copy()->subDays(3);
    DB::table('miles_transactions')->insert([
        'user_id' => 1,
        'batch_id' => generateBatchId('redemption', $redemptionDate),
        'type' => 'redeemed',
        'amount' => -$user1UsedMiles, // negative for redemption
        'remaining_amount' => 0,
        'balance_after' => $user1AvailableMiles,
        'reference_type' => 'manual',
        'reference_id' => null,
        'description' => 'Miles redemption - Gift card purchase',
        'expires_at' => null,
        'is_expired' => false,
        'created_at' => $redemptionDate,
        'updated_at' => $redemptionDate
    ]);
    
    echo "  ✓ Redemption: -{$user1UsedMiles} miles (used from oldest batch first - FIFO)\n";
}

// === USER 2: Admin User ===
echo "\n2. Creating miles for Admin User (ID: 2):\n";

$user2Transactions = [
    // Batch 1: Earned in September - expires THIS MONTH (October 25)
    [
        'earned_date' => $now->copy()->subMonth()->subDays(15), // September 1, 2025
        'expires_date' => $now->copy()->addDays(9), // October 25, 2025 (expires this month!)
        'amount' => 600,
        'remaining' => 600, // unused - about to expire!
        'description' => 'Purchase reward - Order #2001'
    ],
    
    // Batch 2: Earned in October - expires THIS MONTH (October 30)  
    [
        'earned_date' => $now->copy()->subDays(12), // October 4, 2025
        'expires_date' => $now->copy()->addDays(14), // October 30, 2025 (expires this month!)
        'amount' => 800,
        'remaining' => 550, // 250 were used
        'description' => 'Purchase reward - Order #2002'
    ],
    
    // Batch 3: Earned recently - expires in November (safe)
    [
        'earned_date' => $now->copy()->subDays(3), // October 13, 2025
        'expires_date' => $now->copy()->addMonth(), // November 16, 2025
        'amount' => 400,
        'remaining' => 400, // unused
        'description' => 'Purchase reward - Order #2003'
    ]
];

$user2TotalMiles = 0;
$user2AvailableMiles = 0;
$user2UsedMiles = 0;

foreach ($user2Transactions as $index => $transaction) {
    $batchId = generateBatchId('purchase', $transaction['earned_date']);
    
    // Insert earned transaction
    DB::table('miles_transactions')->insert([
        'user_id' => 2,
        'batch_id' => $batchId,
        'type' => 'earned',
        'amount' => $transaction['amount'],
        'remaining_amount' => $transaction['remaining'],
        'balance_after' => 0, // Will calculate later
        'reference_type' => 'order',
        'reference_id' => 2001 + $index,
        'description' => $transaction['description'],
        'expires_at' => $transaction['expires_date']->format('Y-m-d'),
        'is_expired' => false,
        'created_at' => $transaction['earned_date'],
        'updated_at' => $transaction['earned_date']
    ]);
    
    $user2TotalMiles += $transaction['amount'];
    $user2AvailableMiles += $transaction['remaining'];
    $user2UsedMiles += ($transaction['amount'] - $transaction['remaining']);
    
    echo "  ✓ Batch " . ($index + 1) . ": {$transaction['amount']} miles (earned: " . 
         $transaction['earned_date']->format('M j') . ", expires: " . 
         $transaction['expires_date']->format('M j, Y') . ", remaining: {$transaction['remaining']})\n";
}

// Add redemption transaction for User 2 if any miles were used
if ($user2UsedMiles > 0) {
    $redemptionDate = $now->copy()->subDays(1);
    DB::table('miles_transactions')->insert([
        'user_id' => 2,
        'batch_id' => generateBatchId('redemption', $redemptionDate),
        'type' => 'redeemed',
        'amount' => -$user2UsedMiles,
        'remaining_amount' => 0,
        'balance_after' => $user2AvailableMiles,
        'reference_type' => 'manual',
        'reference_id' => null,
        'description' => 'Miles redemption - Product discount',
        'expires_at' => null,
        'is_expired' => false,
        'created_at' => $redemptionDate,
        'updated_at' => $redemptionDate
    ]);
    
    echo "  ✓ Redemption: -{$user2UsedMiles} miles (used from oldest batch first - FIFO)\n";
}

// === CREATE USER_MILES SUMMARY RECORDS ===
echo "\n3. Creating user_miles summary records:\n";

// User 1 summary
DB::table('user_miles')->insert([
    'user_id' => 1,
    'total_miles' => $user1TotalMiles,
    'available_miles' => $user1AvailableMiles,
    'used_miles' => $user1UsedMiles,
    'expired_miles' => 0,
    'created_at' => $now,
    'updated_at' => $now
]);

echo "  ✓ User 1: Total={$user1TotalMiles}, Available={$user1AvailableMiles}, Used={$user1UsedMiles}\n";

// User 2 summary  
DB::table('user_miles')->insert([
    'user_id' => 2,
    'total_miles' => $user2TotalMiles,
    'available_miles' => $user2AvailableMiles,
    'used_miles' => $user2UsedMiles,
    'expired_miles' => 0,
    'created_at' => $now,
    'updated_at' => $now
]);

echo "  ✓ User 2: Total={$user2TotalMiles}, Available={$user2AvailableMiles}, Used={$user2UsedMiles}\n";

// === SUMMARY ===
echo "\n=== DATA CREATION COMPLETE ===\n";
echo "Current Date: October 16, 2025\n\n";

echo "📊 EXPECTED RESULTS:\n";
echo "👤 Test User (ID: 1):\n";
echo "   • Total Miles: {$user1TotalMiles}\n";
echo "   • Available: {$user1AvailableMiles}\n";
echo "   • Expiring in October: 800 miles (from batch earned Aug 11)\n";
echo "   • Risk Level: " . round((800 / $user1AvailableMiles) * 100, 1) . "%\n\n";

echo "👤 Admin User (ID: 2):\n";
echo "   • Total Miles: {$user2TotalMiles}\n";
echo "   • Available: {$user2AvailableMiles}\n";
echo "   • Expiring in October: 1150 miles (600 + 550 from two batches)\n";
echo "   • Risk Level: " . round((1150 / $user2AvailableMiles) * 100, 1) . "%\n\n";

echo "📈 OVERALL SUMMARY:\n";
echo "   • Total Users with Miles: 2\n";
echo "   • Total Available Miles: " . ($user1AvailableMiles + $user2AvailableMiles) . "\n";
echo "   • Total Expiring in October 2025: " . (800 + 1150) . " miles\n\n";

echo "✅ The interface should now show realistic data with proper expiration tracking!\n";
echo "🔄 Refresh the page to see the updated data.\n";
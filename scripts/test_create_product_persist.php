<?php
require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Vendor;
use App\Models\Category;

// Bootstrap Laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Prepare product attributes - both cashback and miles enabled
$attrs = [
    'name' => 'Auto Test Product ' . time(),
    'description' => 'Created by test script',
    'price' => 1000,
    'quantity' => 10,
    'status' => 'active',
    'miles_enabled' => 1,
    'cashback_enabled' => 1,
    'cashback_percentage' => 12.5,
    'commission_rate' => 10.0,
];

// Ensure we have a vendor and category to satisfy NOT NULL constraints
$vendorId = DB::table('vendors')->value('id');
if (!$vendorId) {
    $vendorId = DB::table('vendors')->insertGetId([
        'business_name' => 'Test Vendor',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
}

$categoryId = DB::table('categories')->value('id');
if (!$categoryId) {
    $categoryId = DB::table('categories')->insertGetId([
        'name' => 'Test Category',
        'slug' => 'test-category',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
}

$attrs['vendor_id'] = $vendorId;
$attrs['category_id'] = $categoryId;

// Filter attributes to DB columns and mapping
$toSave = Product::filterAttributesForSave($attrs);

echo "Filtered attributes to save:\n";
print_r($toSave);

// Create the product
$p = Product::create($toSave);

echo "Created product id={$p->id}\n";

// Reload from DB
$p2 = Product::find($p->id);

echo "DB row values:\n";
$fields = [
    'id','name','price','quantity','can_have_miles','can_have_cashback','cashback_percentage','reward_type','reward_amount'
];
foreach ($fields as $f) {
    echo "$f: ";
    echo isset($p2->{$f}) ? var_export($p2->{$f}, true) : "(not set)";
    echo "\n";
}

// Show estimated miles accessor
echo "estimated_earned_miles: " . $p2->estimated_earned_miles . "\n";

?>
<?php
require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\Schema;
use App\Models\Product;

// Bootstrap Laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$attrs = [
    'name' => 'Test product',
    'description' => 'desc',
    'price' => '100',
    'quantity' => 5,
    'status' => 'active',
    // per-product miles not stored; rely on global conversion rate
    'miles_enabled' => true,
    'featured' => true,
    'cashback_enabled' => false,
    'cashback_percentage' => null,
];

$filtered = Product::filterAttributesForSave($attrs);
print_r($filtered);

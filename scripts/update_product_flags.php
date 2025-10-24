<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Models\Product;

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? 6;
$p = Product::find($id);
if (!$p) {
    echo "Product not found\n";
    exit(1);
}

$p->can_have_cashback = true;
$p->cashback_percentage = 5.0;
$p->can_have_miles = true;
$p->save();

echo "Updated product {$id}\n";
echo json_encode(Product::find($id)->toArray(), JSON_PRETTY_PRINT) . "\n";

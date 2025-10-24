<?php
// Usage: php scripts/print_product.php <id>
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? null;
if (!$id) {
    echo json_encode(['error' => 'Missing product id']);
    exit(1);
}

use App\Models\Product;

$p = Product::with(['images', 'category', 'vendor'])->find($id);
use Illuminate\Support\Facades\Schema;

$p = Product::with(['images', 'category', 'vendor', 'attributeValues.attribute', 'attributeValues.option'])->find($id);
$columns = Schema::getColumnListing('products');
if (!$p) {
    echo json_encode(null);
    exit(0);
}

echo json_encode(['columns' => $columns, 'product' => $p->toArray()], JSON_PRETTY_PRINT);

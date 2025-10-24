<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Models\Product;

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? null;
if (!$id) {
    echo "Usage: php dump_product.php {id}\n";
    exit(1);
}

$p = Product::find($id);
if (!$p) {
    echo "Product not found\n";
    exit(1);
}

echo json_encode($p->toArray(), JSON_PRETTY_PRINT) . "\n";

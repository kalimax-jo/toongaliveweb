<?php
// Usage: php scripts/print_product_raw.php <id>
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? null;
if (!$id) {
    echo json_encode(['error' => 'Missing product id']);
    exit(1);
}

use Illuminate\Support\Facades\DB;

$row = DB::table('products')->where('id', $id)->first();
if (!$row) {
    echo json_encode(null);
    exit(0);
}

// Convert stdClass to array
$arr = (array) $row;

echo json_encode($arr, JSON_PRETTY_PRINT);

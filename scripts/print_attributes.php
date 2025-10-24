<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$subcat = $argv[1] ?? null;
if (!$subcat) { echo "Usage: php scripts/print_attributes.php <subcategory_id>\n"; exit(1); }

$attrs = App\Models\Attribute::where('subcategory_id', $subcat)->get();
echo json_encode($attrs->toArray(), JSON_PRETTY_PRINT);

<?php
// Usage: php scripts/set_can_have_miles.php <id> <0|1>
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? null;
$val = $argv[2] ?? null;
if (!$id || !in_array($val, ['0','1','true','false','yes','no'], true)) {
    echo "Usage: php scripts/set_can_have_miles.php <id> <0|1>\n";
    exit(1);
}
$bool = in_array($val, ['1','true','yes'], true) ? 1 : 0;

use Illuminate\Support\Facades\DB;
$row = DB::table('products')->where('id', $id)->first();
if (!$row) {
    echo "Product not found\n";
    exit(1);
}

echo "Before: can_have_miles = " . ($row->can_have_miles ? '1' : '0') . "\n";
DB::table('products')->where('id', $id)->update(['can_have_miles' => $bool, 'updated_at' => date('Y-m-d H:i:s')]);
$row2 = DB::table('products')->where('id', $id)->first();
echo "After: can_have_miles = " . ($row2->can_have_miles ? '1' : '0') . "\n";

<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = $argv[1] ?? null;
if (!$id) { echo "Usage: php scripts/print_edit_context.php <product_id>\n"; exit(1); }

use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Attribute;
use Illuminate\Support\Facades\DB;

$p = Product::with(['attributeValues.attribute','attributeValues.option','images','category','vendor'])->find($id);
if (!$p) { echo json_encode(['error' => 'product not found'], JSON_PRETTY_PRINT); exit(0); }

$categoryId = $p->category_id;
$subcats = Subcategory::where('category_id', $categoryId)->get()->toArray();

$subcatId = $p->subcategory_id ?? null;
$attributes = [];
if ($subcatId) {
    $attributes = Attribute::where('subcategory_id', $subcatId)->get()->toArray();
    foreach ($attributes as &$a) {
        $opts = DB::table('attribute_options')->where('attribute_id', $a['id'])->get()->toArray();
        $a['options'] = json_decode(json_encode($opts), true);
    }
}

$out = [
    'product' => $p->toArray(),
    'subcategories_for_category' => $subcats,
    'attributes_for_subcategory' => $attributes
];

echo json_encode($out, JSON_PRETTY_PRINT);

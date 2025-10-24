<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Attribute;
use App\Models\AttributeOption;

$subcatId = 1;
$attr = Attribute::create([
    'name' => 'Color',
    'slug' => 'color',
    'type' => 'select',
    'unit' => null,
    'is_filterable' => true,
    'is_required' => false,
    'metadata' => null,
    'subcategory_id' => $subcatId
]);

AttributeOption::create(['attribute_id' => $attr->id, 'label' => 'Red', 'value' => 'red']);
AttributeOption::create(['attribute_id' => $attr->id, 'label' => 'Blue', 'value' => 'blue']);

echo json_encode(['attribute' => $attr->toArray(), 'options' => $attr->options()->get()->toArray()], JSON_PRETTY_PRINT);

<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$p = App\Models\Product::find(11);
$p->subcategory_id = 3;
$p->save();
echo json_encode(App\Models\Product::with('attributeValues.attribute')->find(11)->toArray(), JSON_PRETTY_PRINT);

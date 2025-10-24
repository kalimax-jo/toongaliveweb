<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::with(['attributeValues.attribute','attributeValues.option'])->find(11);
echo json_encode($p ? $p->toArray() : null, JSON_PRETTY_PRINT);

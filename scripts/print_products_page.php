<?php
// Usage: php scripts/print_products_page.php [page]
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$page = $argv[1] ?? 1;
use App\Models\Product;

$products = Product::with(['category','vendor','images'])->orderBy('created_at','desc')->paginate(20, ['*'], 'page', $page);

$products->getCollection()->transform(function($product){
    $set = !empty($product->featured_image) ? $product->featured_image : null;
    if(empty($set)){
        $firstPath = data_get($product, 'images.0.path');
        if(!empty($firstPath)) $set = $firstPath;
    }
    if(!empty($set)){
        if(Illuminate\Support\Str::startsWith($set, ['http://','https://'])) {
            $product->featured_image = $set;
        } else {
            $product->featured_image = ltrim($set, '/');
        }
    }
    return $product;
});

echo json_encode($products->toArray(), JSON_PRETTY_PRINT);

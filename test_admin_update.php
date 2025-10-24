<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Product;

try {
    // pick a product that exists (created earlier as id 2)
    $id = 2;
    $product = Product::find($id);
    if (!$product) {
        echo "Product {$id} not found\n";
        exit(1);
    }

    $payload = [
        'name' => $product->name . ' (edited)',
        'description' => $product->description,
        'price' => $product->price,
        'sale_price' => $product->sale_price,
        'category_id' => $product->category_id,
        'status' => 'active',
        'quantity' => $product->quantity + 1,
        'featured' => '1',
        'commission_rate' => '3.5',
        'cashback_enabled' => '1',
        'cashback_percentage' => '1.5'
    ];

    $req = Request::create("/admin/products/{$id}", 'POST', $payload);

    $controller = new ProductController();
    $response = $controller->update($req, $id);

    echo "Update invoked, response is redirect-type (\n";
    $p = Product::find($id);
    print_r($p->toArray());

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

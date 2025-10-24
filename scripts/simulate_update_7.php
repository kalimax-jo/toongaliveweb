<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Product;

$id = 7;
$p = Product::find($id);
if (!$p) {
    echo "Product $id not found\n";
    exit(1);
}

echo "Before update:\n";
print_r($p->toArray());

$payload = [
    'name' => $p->name . ' (edited)',
    'description' => $p->description,
    'price' => $p->price,
    'sale_price' => $p->sale_price,
    'category_id' => $p->category_id,
    'status' => 'active',
    'quantity' => $p->quantity,
    'featured' => '0',
    'commission_rate' => '7.25',
    'cashback_enabled' => '1',
    'cashback_percentage' => '4.5',
    'miles_enabled' => '1'
];

$req = Request::create("/admin/products/{$id}", 'POST', $payload);
$controller = new ProductController();
$response = $controller->update($req, $id);

echo "After update (fresh):\n";
$p2 = Product::find($id);
print_r($p2->toArray());

?>
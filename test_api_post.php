<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;

try {
    $c = Category::firstOrCreate(['name' => 'Tcat_api'], ['description' => 'desc', 'color' => '#000000', 'is_active' => true]);
    $v = Vendor::firstOrCreate(['email' => 'vendor_api@example.com'], ['category_id' => $c->id, 'business_name' => 'Vendor API', 'contact_name' => 'Contact', 'phone' => '000', 'address' => 'addr', 'description' => 'desc', 'status' => 'approved']);

    $payload = [
        'name' => 'API Product',
        'description' => 'desc',
        'price' => '19.99',
        'sale_price' => '15.00',
        'category_id' => $c->id,
        'vendor_id' => $v->id,
        'status' => 'active',
        'quantity' => '20',
        'featured' => '0',
        'commission_rate' => '5.00',
        'cashback_enabled' => '1',
        'cashback_percentage' => '2.5',
        'miles_enabled' => '0',
        // images omitted for this test
    ];

    $req = Request::create('/api/admin/products', 'POST', $payload);
    $controller = new ProductController();

    $response = $controller->store($req);

    echo "Response status: " . ($response->getStatusCode() ?? 'no status') . "\n";
    echo "Response content:\n" . $response->getContent() . "\n";

    // Verify product exists
    $prod = Product::where('name', 'API Product')->first();
    if ($prod) {
        echo "Product persisted with id: {$prod->id}\n";
    } else {
        echo "Product not found after store call\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}

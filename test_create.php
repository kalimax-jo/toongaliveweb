<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;

try {
    $c = Category::firstOrCreate(['name' => 'Tcat2'], ['description' => 'desc', 'color' => '#000000', 'is_active' => true]);
    echo "Category id: {$c->id}\n";
    $v = Vendor::firstOrCreate(['email' => 'vendor2@example.com'], ['category_id' => $c->id, 'business_name' => 'Vendor2', 'contact_name' => 'Contact', 'phone' => '000', 'address' => 'addr', 'description' => 'desc', 'status' => 'approved']);
    echo "Vendor id: {$v->id}\n";
    // Prepare product payload and map logical fields to actual DB columns
    $payload = [
        'name' => 'Test Product Script',
        'description' => 'desc',
        'price' => 12.34,
        'category_id' => $c->id,
        'vendor_id' => $v->id,
        'status' => 'active',
        'quantity' => 5,
        'featured' => false,
    ];

    // Map logical status to actual DB column if needed
    $statusCol = Product::productStatusColumn();
    if ($statusCol) {
        $payload[$statusCol] = Product::resolveStatusValue($payload['status']);
    }
    unset($payload['status']);

    // Map quantity -> stock_quantity if column exists
    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'stock_quantity') && isset($payload['quantity'])) {
        $payload['stock_quantity'] = $payload['quantity'];
    }

    // Map featured -> is_featured if column exists
    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'is_featured')) {
        $payload['is_featured'] = $payload['featured'];
    }
    if (!\Illuminate\Support\Facades\Schema::hasColumn('products', 'featured') && isset($payload['featured'])) {
        unset($payload['featured']);
    }

    $p = Product::create($payload);
    echo "Product created: {$p->id}\n";
    print_r($p->toArray());
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

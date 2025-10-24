<?php
require __DIR__ . '/../vendor/autoload.php';

// Boot the framework for a small integration test
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();

// Create a parent category via model to avoid auth/CSRF
use App\Models\Category;

$parent = Category::create([
    'name' => 'Test Parent Category ' . time(),
    'description' => 'Parent for testing',
    'color' => '#FF0000',
    'default_commission_rate' => 10,
    'default_reward_type' => 'miles',
    'sort_order' => 0,
    'is_active' => true,
]);

echo "Created parent category id={$parent->id}\n";

// Create child category and persist parent_id into settings
$child = Category::create([
    'name' => 'Test Child Category ' . time(),
    'description' => 'Child for testing',
    'color' => '#00FF00',
    'default_commission_rate' => 5,
    'default_reward_type' => 'cashback',
    'sort_order' => 1,
    'is_active' => true,
]);

$settings = $child->settings ?? [];
if (!is_array($settings)) $settings = [];
$settings['parent_id'] = $parent->id;
$child->settings = $settings;
$child->save();

echo "Created child category id={$child->id} parent_id={$parent->id}\n";

// Reload categories via controller method to see returned structure
$controller = new App\Http\Controllers\Admin\AdminController();
$response = $controller->categories();

echo "Controller returned categories count: " . count($response->getData()->categories) . "\n";

// Show the child entry
foreach ($response->getData()->categories as $c) {
    if ($c->id == $child->id) {
        echo "Child from controller: id={$c->id} name={$c->name} parent_id={$c->parent_id} parent_name={$c->parent_name}\n";
    }
}

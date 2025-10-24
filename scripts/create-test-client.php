<?php
// run with: php scripts/create-test-client.php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'client-test+' . time() . '@example.com';
$user = User::create([
    'name' => 'Client Test',
    'email' => $email,
    'password' => Hash::make('password123'),
    'role' => 'client',
    'is_active' => true,
]);

echo "Created user: {$user->id} {$user->email} role={$user->role}\n";

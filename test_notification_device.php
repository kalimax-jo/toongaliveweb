<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Laravel\Sanctum\Sanctum;

// Get first user or create one
$user = User::first();

if (!$user) {
    echo "No users found in database. Creating test user...\n";
    $user = User::create([
        'name' => 'Test User',
        'phone' => '1234567890',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
    echo "Created user ID: " . $user->id . "\n";
} else {
    echo "Using existing user ID: " . $user->id . "\n";
}

// Create a new token
$token = $user->createToken('test-notification-device')->plainTextToken;

echo "\nSanctum Token:\n";
echo $token . "\n";
echo "\nUse this token in the Authorization header:\n";
echo "Authorization: Bearer $token\n";

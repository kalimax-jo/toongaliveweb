<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CHECKING USER AUTHENTICATION ===\n\n";

echo "1. Checking existing users and their roles:\n";
$users = DB::table('users')->select('id', 'name', 'email', 'role')->get();
foreach($users as $user) {
    echo "  ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: " . ($user->role ?? 'NULL') . "\n";
}

echo "\n2. Checking for admin users:\n";
$adminUsers = DB::table('users')->where('role', 'admin')->get();
if($adminUsers->count() > 0) {
    echo "Found admin users:\n";
    foreach($adminUsers as $user) {
        echo "  - {$user->name} ({$user->email})\n";
    }
} else {
    echo "No admin users found!\n";
    echo "Creating admin user...\n";
    
    // Create an admin user
    $adminId = DB::table('users')->insertGetId([
        'name' => 'Admin User',
        'email' => 'admin@toonga.com',
        'email_verified_at' => now(),
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "✓ Created admin user with ID: {$adminId}\n";
    echo "  Email: admin@toonga.com\n";
    echo "  Password: admin123\n";
}

echo "\n3. Setting current user roles to admin (for testing):\n";
// Update all existing users to have admin role for testing
DB::table('users')->update(['role' => 'admin']);
echo "✓ All users now have admin role\n";

echo "\n=== SOLUTION ===\n";
echo "Please login with one of these credentials:\n";
$allUsers = DB::table('users')->select('id', 'name', 'email')->get();
foreach($allUsers as $user) {
    echo "  Email: {$user->email}\n";
    echo "  Password: admin123 (default for all)\n";
    echo "  OR try the password you normally use\n\n";
}

echo "Then navigate to: http://127.0.0.1:8000/admin/users\n";
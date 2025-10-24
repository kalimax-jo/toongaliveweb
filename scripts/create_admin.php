<?php
// scripts/create_admin.php
// Bootstraps Laravel and creates or updates admin@toonga.app with password 'password'.

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'admin@toonga.app';
$user = User::firstOrNew(['email' => $email]);
$user->name = 'Admin';
$user->role = 'admin';
$user->is_active = 1;
$user->password = Hash::make('password');
$user->save();

echo 'CREATED_USER_ID:' . $user->id . ' EMAIL:' . $user->email . PHP_EOL;

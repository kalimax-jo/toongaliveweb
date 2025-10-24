<?php
// Usage: php scripts/promote-to-admin.php <email|id>
if ($argc < 2) {
    echo "Usage: php scripts/promote-to-admin.php <email|id>\n";
    exit(1);
}

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$arg = $argv[1];
if (is_numeric($arg)) {
    $user = User::find($arg);
} else {
    $user = User::where('email', $arg)->first();
}

if (!$user) {
    echo "User not found: $arg\n";
    exit(1);
}

$user->role = 'admin';
$user->is_active = true;
$user->save();

echo "Promoted user {$user->id} {$user->email} to admin\n";

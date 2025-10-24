<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$u = User::where('email', 'admin@toonga.app')->first();
if ($u) {
    echo 'FOUND_ID:' . $u->id . ' EMAIL:' . $u->email . PHP_EOL;
} else {
    echo 'NOT FOUND' . PHP_EOL;
}

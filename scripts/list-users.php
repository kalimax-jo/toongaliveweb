<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$users = User::select('id','name','email','role','is_active')->orderBy('id')->get();
foreach ($users as $u) {
    echo sprintf("%3d | %-20s | %-30s | %-10s | %s\n", $u->id, $u->name, $u->email, $u->role, $u->is_active ? 'active' : 'inactive');
}

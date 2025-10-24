<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "User counts and duplicates report\n";
echo str_repeat('=',40) . "\n";

$total = DB::table('users')->count();
echo "Total users: $total\n\n";

// Duplicates by email
$dupsByEmail = DB::table('users')
    ->select('email', DB::raw('count(*) as cnt'))
    ->groupBy('email')
    ->having('cnt', '>', 1)
    ->orderByDesc('cnt')
    ->get();

if (count($dupsByEmail) > 0) {
    echo "Duplicate emails:\n";
    foreach ($dupsByEmail as $d) {
        echo " - {$d->email}: {$d->cnt}\n";
    }
} else {
    echo "No duplicate emails found.\n";
}

echo "\nMost recent 30 users (id, name, email, role, created_at):\n";
$recent = DB::table('users')->select('id','name','email','role','is_active','created_at')->orderByDesc('created_at')->limit(30)->get();
foreach ($recent as $r) {
    echo "{$r->id}\t{$r->name}\t{$r->email}\t{$r->role}\t" . ($r->is_active ? 'active' : 'inactive') . "\t{$r->created_at}\n";
}

echo "\nSample users with same name (group by name):\n";
$dupsByName = DB::table('users')
    ->select('name', DB::raw('count(*) as cnt'))
    ->groupBy('name')
    ->having('cnt', '>', 1)
    ->orderByDesc('cnt')
    ->limit(20)
    ->get();

if (count($dupsByName) > 0) {
    foreach ($dupsByName as $d) {
        echo " - {$d->name}: {$d->cnt}\n";
    }
} else {
    echo "No duplicate names found.\n";
}

echo "\nDone.\n";

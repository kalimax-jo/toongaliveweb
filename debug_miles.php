<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CHECKING DATABASE TABLES ===\n\n";

echo "1. USERS:\n";
$users = DB::table('users')->select('id', 'name', 'email')->get();
foreach($users as $user) {
    echo "  User {$user->id}: {$user->name} ({$user->email})\n";
}

echo "\n2. USER_MILES:\n";
$userMiles = DB::table('user_miles')->get();
foreach($userMiles as $miles) {
    echo "  User {$miles->user_id}: Total={$miles->total_miles}, Available={$miles->available_miles}, Used={$miles->used_miles}, Expired={$miles->expired_miles}\n";
}

echo "\n3. MILES_TRANSACTIONS COLUMNS:\n";
$columns = DB::select('SHOW COLUMNS FROM miles_transactions');
foreach($columns as $column) {
    echo "  {$column->Field} ({$column->Type})\n";
}

echo "\n4. MILES_TRANSACTIONS SAMPLE DATA:\n";
$transactions = DB::table('miles_transactions')
    ->select('id', 'user_id', 'type', 'amount', 'remaining_amount', 'expires_at', 'is_expired')
    ->orderBy('id')
    ->limit(10)
    ->get();

foreach($transactions as $tx) {
    echo "  ID: {$tx->id}, User: {$tx->user_id}, Type: {$tx->type}, Amount: {$tx->amount}";
    if(isset($tx->remaining_amount)) {
        echo ", Remaining: {$tx->remaining_amount}";
    }
    if(isset($tx->expires_at)) {
        echo ", Expires: {$tx->expires_at}";
    }
    if(isset($tx->is_expired)) {
        echo ", Expired: " . ($tx->is_expired ? 'Yes' : 'No');
    }
    echo "\n";
}

echo "\n5. CHECKING FOR EXPIRING MILES IN OCTOBER 2025:\n";
$currentMonthStart = '2025-10-01';
$currentMonthEnd = '2025-10-31';

$expiringMiles = DB::table('miles_transactions')
    ->select('user_id', 'remaining_amount', 'expires_at')
    ->where('type', 'earned')
    ->where('is_expired', false)
    ->where('remaining_amount', '>', 0)
    ->whereBetween('expires_at', [$currentMonthStart, $currentMonthEnd])
    ->get();

if($expiringMiles->count() > 0) {
    foreach($expiringMiles as $expiring) {
        echo "  User {$expiring->user_id}: {$expiring->remaining_amount} miles expiring on {$expiring->expires_at}\n";
    }
} else {
    echo "  No miles expiring in October 2025\n";
}

echo "\nDone!\n";
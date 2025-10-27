<?php

require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check settings
$settings = DB::table('settings')->where('category', 'rewards')->get();
print_r($settings);
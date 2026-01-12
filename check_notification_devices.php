<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\NotificationDevice;

// Get all notification devices
$devices = NotificationDevice::all();

echo "Total notification devices: " . count($devices) . "\n";
echo "======================================\n";

foreach ($devices as $device) {
    echo "ID: " . $device->id . "\n";
    echo "  User ID: " . $device->user_id . "\n";
    echo "  Token: " . $device->token . "\n";
    echo "  Platform: " . ($device->platform ?? 'null') . "\n";
    echo "  App Version: " . ($device->app_version ?? 'null') . "\n";
    echo "  Last Seen: " . $device->last_seen_at . "\n";
    echo "  Created At: " . $device->created_at . "\n";
    echo "  Updated At: " . $device->updated_at . "\n";
    echo "--------------------------------------\n";
}

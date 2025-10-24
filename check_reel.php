<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$reel = App\Models\Reel::find(5);

if ($reel) {
    echo json_encode([
        'id' => $reel->id,
        'title' => $reel->title,
        'video_url' => $reel->video_url,
        'video_type' => $reel->video_type,
        'status' => $reel->status ?? 'N/A'
    ], JSON_PRETTY_PRINT);
} else {
    echo "Reel #5 not found\n";
}

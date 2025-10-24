<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Reel;
$reels = Reel::orderByDesc('id')->take(10)->get();
foreach ($reels as $r) {
    echo $r->id . ' - ' . $r->title . ' - ' . $r->video_type . ' - ' . $r->video_url . PHP_EOL;
}

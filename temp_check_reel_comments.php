<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ReelComment;
use Illuminate\Support\Facades\DB;

$count = ReelComment::count();
echo "reel_comments_count={$count}\n";

$last = ReelComment::query()->latest('id')->first();
if ($last) {
    echo "last_comment: id={$last->id} reel_id={$last->reel_id} user_id={$last->user_id} created_at={$last->created_at}\n";
    echo "comment={$last->comment}\n";
}

// Show top 5 reels with most comments, to sanity-check linkage
$top = ReelComment::query()
    ->select('reel_id', DB::raw('COUNT(*) as c'))
    ->groupBy('reel_id')
    ->orderByDesc('c')
    ->limit(5)
    ->get();

echo "top_reel_ids_by_comments:\n";
foreach ($top as $row) {
    echo "- reel_id={$row->reel_id} comments={$row->c}\n";
}

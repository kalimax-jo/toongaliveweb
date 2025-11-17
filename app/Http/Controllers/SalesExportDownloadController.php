<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SalesExportDownloadController extends Controller
{
    public function __invoke(string $token, string $format)
    {
        $cacheKey = "sales_export:{$token}";
        $payload = Cache::get($cacheKey);

        if (!$payload || ($payload['format'] ?? null) !== $format) {
            abort(404);
        }

        $path = $payload['path'] ?? null;
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('local')->path($path),
            $payload['filename'] ?? basename($path),
            ['Content-Type' => $payload['mime'] ?? 'text/csv']
        );
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MediaLibraryController extends Controller
{
    private function context(Request $request): string
    {
        return (string) ($request->route('context') ?? 'admin');
    }

    public function index(Request $request): JsonResponse
    {
        $context = $this->context($request);
        $query = DB::table('media_assets');

        if ($context === 'vendor') {
            $vendorId = (int) $request->attributes->get('vendor_id');
            $query->where('vendor_id', $vendorId);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }
        if ($visibility = $request->query('visibility')) {
            $query->whereJsonContains('visibilities_json', $visibility)
                ->orWhere('visibility', $visibility);
        }
        if ($scope = $request->query('scope')) {
            $query->whereJsonContains('scopes_json', $scope);
        }
        if ($active = $request->query('active')) {
            $query->where('is_active', filter_var($active, FILTER_VALIDATE_BOOLEAN));
        }
        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', '%' . $search . '%')
                  ->orWhere('description', 'ilike', '%' . $search . '%')
                  ->orWhere('path', 'ilike', '%' . $search . '%');
            });
        }

        $items = $query
            ->orderByDesc('created_at')
            ->limit(500)
            ->get()
            ->map(function ($item) {
                $item->access_url = url('/media/' . $item->id);
                return $item;
            });

        return response()->json(['items' => $items]);
    }

    public function store(Request $request): JsonResponse
    {
        $context = $this->context($request);
        $user = auth()->user();

        if (!$request->hasFile('file')) {
            $limit = ini_get('upload_max_filesize') ?: 'unknown';
            return response()->json(['message' => 'File is required (or exceeds server upload limit: ' . $limit . ')'], 422);
        }

        $file = $request->file('file');
        $mime = (string) $file->getMimeType();

        $isImage = str_starts_with($mime, 'image/');
        $isVideo = str_starts_with($mime, 'video/');
        if (!$isImage && !$isVideo) {
            return response()->json(['message' => 'Only image or video files are allowed'], 422);
        }

        $maxSizeMb = $request->input('max_size_mb');
        if ($maxSizeMb !== null) {
            $maxBytes = (int) $maxSizeMb * 1024 * 1024;
            if ($maxBytes > 0 && $file->getSize() > $maxBytes) {
                return response()->json(['message' => 'File exceeds max upload size'], 422);
            }
        }

        $type = $isImage ? 'image' : 'video';
        $folder = $type === 'image' ? 'media/images' : 'media/videos';
        $path = $file->store($folder, 'local');
        $url = url('/media');

        $width = null;
        $height = null;
        if ($isImage) {
            try {
                $dim = getimagesize($file->getRealPath());
                if ($dim) {
                    $width = $dim[0] ?? null;
                    $height = $dim[1] ?? null;
                }
            } catch (\Throwable $e) {
            }
        }

        $vendorId = null;
        if ($context === 'vendor') {
            $vendorId = (int) $request->attributes->get('vendor_id');
        }

        $scopes = $request->input('scopes', []);
        if (!is_array($scopes)) {
            $scopes = [];
        }
        $visibilities = $request->input('visibilities', []);
        if (!is_array($visibilities) || empty($visibilities)) {
            $visibilities = [$request->input('visibility', 'private')];
        }

        $id = DB::table('media_assets')->insertGetId([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'type' => $type,
            'disk' => 'local',
            'path' => $path,
            'url' => $url,
            'mime_type' => $mime,
            'size_bytes' => (int) $file->getSize(),
            'width' => $width,
            'height' => $height,
            'duration_seconds' => null,
            'visibility' => $request->input('visibility', 'private'),
            'visibilities_json' => empty($visibilities) ? null : json_encode(array_values($visibilities)),
            'scopes_json' => empty($scopes) ? null : json_encode(array_values($scopes)),
            'uploader_user_id' => $user?->id,
            'uploader_role' => $context,
            'vendor_id' => $vendorId,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $item = DB::table('media_assets')->where('id', $id)->first();
        $item->access_url = url('/media/' . $item->id);
        $item->url = $item->access_url;
        return response()->json(['item' => $item], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $context = $this->context($request);
        $query = DB::table('media_assets')->where('id', $id);

        if ($context === 'vendor') {
            $vendorId = (int) $request->attributes->get('vendor_id');
            $query->where('vendor_id', $vendorId);
        }

        $item = $query->first();
        if (!$item) {
            return response()->json(['message' => 'Media not found'], 404);
        }

        $scopes = $request->input('scopes', null);
        if ($scopes !== null && !is_array($scopes)) {
            $scopes = [];
        }
        $visibilities = $request->input('visibilities', null);
        if ($visibilities !== null && !is_array($visibilities)) {
            $visibilities = [];
        }

        DB::table('media_assets')->where('id', $id)->update([
            'title' => $request->input('title', $item->title),
            'description' => $request->input('description', $item->description),
            'visibility' => $request->input('visibility', $item->visibility),
            'visibilities_json' => $visibilities === null ? $item->visibilities_json : (empty($visibilities) ? null : json_encode(array_values($visibilities))),
            'scopes_json' => $scopes === null ? $item->scopes_json : (empty($scopes) ? null : json_encode(array_values($scopes))),
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : $item->is_active,
            'updated_at' => now(),
        ]);

        $updated = DB::table('media_assets')->where('id', $id)->first();
        $updated->access_url = url('/media/' . $updated->id);
        $updated->url = $updated->access_url;
        return response()->json(['item' => $updated]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $context = $this->context($request);
        $query = DB::table('media_assets')->where('id', $id);

        if ($context === 'vendor') {
            $vendorId = (int) $request->attributes->get('vendor_id');
            $query->where('vendor_id', $vendorId);
        }

        $item = $query->first();
        if (!$item) {
            return response()->json(['message' => 'Media not found'], 404);
        }

        if (!empty($item->path)) {
            try {
                Storage::disk('public')->delete($item->path);
            } catch (\Throwable $e) {
            }
        }

        DB::table('media_assets')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
}

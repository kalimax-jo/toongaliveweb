<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MediaServeController extends Controller
{
    public function show(Request $request, int $id)
    {
        $item = DB::table('media_assets')->where('id', $id)->first();
        if (!$item || empty($item->path)) {
            return response('Not found', 404);
        }

        $visibilities = $item->visibilities_json ? json_decode($item->visibilities_json, true) : [$item->visibility];
        $visibilities = array_values(array_filter(is_array($visibilities) ? $visibilities : []));
        $scopes = $item->scopes_json ? json_decode($item->scopes_json, true) : [];
        $scopes = array_values(array_filter(is_array($scopes) ? $scopes : []));

        $user = auth()->user();
        $role = $user?->role ? strtolower((string) $user->role) : null;

        $isPublic = in_array('public', $visibilities, true) && in_array('public', $scopes, true);
        if ($isPublic) {
            return $this->serveFile($item->path, $item->mime_type, $item->disk);
        }

        if (!$user) {
            return response('Forbidden', 403);
        }

        // Admin can access any non-public media for management
        if ($role === 'admin') {
            return $this->serveFile($item->path, $item->mime_type, $item->disk);
        }

        $roleAllowed = false;
        if ($role === 'sales' && in_array('sales', $visibilities, true)) {
            $roleAllowed = true;
        }
        if ($role === 'vendor' && in_array('vendor', $visibilities, true)) {
            $roleAllowed = true;
            if ($item->vendor_id) {
                $vendorId = DB::table('vendors')->where('user_id', $user->id)->value('id');
                if (!$vendorId || (int) $vendorId !== (int) $item->vendor_id) {
                    $roleAllowed = false;
                }
            }
        }

        if (!$roleAllowed) {
            return response('Forbidden', 403);
        }

        // Scope enforcement for authenticated users
        if (in_array('internal', $scopes, true)) {
            return $this->serveFile($item->path, $item->mime_type, $item->disk);
        }
        if ($role === 'vendor' && in_array('vendor_portal', $scopes, true)) {
            return $this->serveFile($item->path, $item->mime_type, $item->disk);
        }
        if ($role === 'sales' && in_array('sales_portal', $scopes, true)) {
            return $this->serveFile($item->path, $item->mime_type);
        }

        return response('Forbidden', 403);
    }

    private function serveFile(string $path, ?string $mimeType, ?string $disk = null)
    {
        $disk = $disk ?: 'local';
        if (!Storage::disk($disk)->exists($path)) {
            return response('Not found', 404);
        }

        $fullPath = Storage::disk($disk)->path($path);
        $headers = [];
        if ($mimeType) {
            $headers['Content-Type'] = $mimeType;
        }

        return response()->file($fullPath, $headers);
    }
}

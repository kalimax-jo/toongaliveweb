<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteLogoController extends Controller
{
    public function show()
    {
        $logoPath = Setting::get('site_logo');
        $logoUrl = $this->resolveLogoUrl($logoPath);

        return response()->json([
            'logo_url' => $logoUrl,
            'logo_path' => $logoPath,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'logo' => 'required|image|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        $file = $validated['logo'];
        $filename = 'site_logo_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('settings', $filename, 'public');

        $this->deleteOldLogo();
        Setting::set('site_logo', $path, 'file');
        Setting::clearCache();

        return response()->json([
            'logo_url' => $this->resolveLogoUrl($path),
            'logo_path' => $path,
        ]);
    }

    private function resolveLogoUrl(?string $path): string
    {
        if (!$path) {
            return asset('image/logo.png');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (Str::startsWith($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }

    private function deleteOldLogo(): void
    {
        $oldPath = Setting::get('site_logo');
        if (!$oldPath) {
            return;
        }

        $normalized = ltrim($oldPath, '/');
        if (Str::startsWith($normalized, 'storage/')) {
            $normalized = Str::after($normalized, 'storage/');
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ResolvesCategoryIcons
{
    protected function resolveCategoryIconUrl(?string $storedPath, ?string $slug = null, bool $allowFallback = true, ?string $explicitUrl = null): ?string
    {
        $explicit = $this->resolveIconPath($explicitUrl);
        if ($explicit) {
            return $explicit;
        }

        $uploaded = $this->resolveIconPath($storedPath);
        if ($uploaded) {
            return $uploaded;
        }

        return $allowFallback ? $this->resolveCategoryIconFallback($slug) : null;
    }

    protected function resolveIconPath(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $value)) {
            return $value;
        }

        $path = ltrim(str_replace('\\', '/', $value), '/');
        if ($path === '') {
            return null;
        }

        if (!Str::contains($path, '/') && !Str::contains($path, '.')) {
            return null;
        }

        if (Str::startsWith($path, 'public/')) {
            $path = Str::after($path, 'public/');
        }

        if (Str::startsWith($path, 'storage/')) {
            $storagePath = Str::after($path, 'storage/');
            if (Storage::disk('public')->exists($storagePath)) {
                return Storage::disk('public')->url($storagePath);
            }

            $publicCandidate = public_path('storage/' . $storagePath);
            if (is_file($publicCandidate)) {
                return asset('storage/' . $storagePath);
            }

            return '/' . ltrim($path, '/');
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        $publicCandidate = public_path($path);
        if (is_file($publicCandidate)) {
            return asset($path);
        }

        return '/' . $path;
    }

    protected function resolveCategoryIconFallback(?string $slug): ?string
    {
        if (!$slug) {
            return null;
        }

        $slug = Str::slug($slug);
        $candidates = [
            "storage/categories/{$slug}.png",
            "storage/categories/{$slug}.jpg",
            "storage/categories/{$slug}.jpeg",
            "image/{$slug}.png",
            "image/{$slug}.jpg",
            "image/{$slug}.jpeg",
        ];

        foreach ($candidates as $path) {
            if (is_file(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VendorFollow;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Reel extends Model
{
    protected $fillable = [
        'vendor_id', 'title', 'description', 'video_type', 'video_url', 'thumbnail', 'linked_product_id',
        'duration', 'is_active', 'likes_count', 'comments_count', 'saves_count', 'views_count'
    ];

    protected $appends = ['thumbnail_url'];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function vendorProfile(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'user_id');
    }

    /**
     * Followers of the vendor who owns this reel.
     */
    public function vendorFollowers(): HasMany
    {
        return $this->hasMany(VendorFollow::class, 'vendor_id', 'vendor_id');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!empty($this->thumbnail)) {
            // If stored path is relative to public disk, resolve to full URL
            if (!Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return Storage::disk('public')->url($this->thumbnail);
            }
            return $this->thumbnail;
        }

        $url = $this->video_url ?? '';
        if (!$url) {
            return null;
        }

        // YouTube thumbnail detection
        if (Str::contains($url, ['youtube.com', 'youtu.be'])) {
            $patterns = [
                '/youtu\.be\/([\w-]{6,})/i',
                '/v=([\w-]{6,})/i',
                '/\/embed\/([\w-]{6,})/i',
                '/\/shorts\/([\w-]{6,})/i',
            ];
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $url, $m) && !empty($m[1])) {
                    return "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg";
                }
            }
        }

        return null;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'linked_product_id');
    }

    public function offer(): HasOne
    {
        return $this->hasOne(ReelProduct::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ReelLike::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReelComment::class);
    }

    public function saves(): HasMany
    {
        return $this->hasMany(ReelSave::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(ReelView::class);
    }
}

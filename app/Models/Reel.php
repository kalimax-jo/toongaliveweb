<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reel extends Model
{
    protected $fillable = [
        'vendor_id', 'title', 'description', 'video_type', 'video_url', 'thumbnail', 'linked_product_id',
        'duration', 'is_active', 'likes_count', 'comments_count', 'saves_count', 'views_count'
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function vendorProfile(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'user_id');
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

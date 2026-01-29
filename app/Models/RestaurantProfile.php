<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantProfile extends Model
{
    protected $fillable = [
        'vendor_id',
        'name',
        'description',
        'policies',
        'map_image_url',
        'gallery',
        'menu',
        'services',
        'layout',
    ];

    protected $casts = [
        'gallery' => 'array',
        'menu' => 'array',
        'services' => 'array',
        'layout' => 'array',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}

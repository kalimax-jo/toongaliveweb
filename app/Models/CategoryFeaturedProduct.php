<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryFeaturedProduct extends Model
{
    protected $fillable = [
        'category_id',
        'product_id',
        'title',
        'description',
        'image_url',
        'order_index',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'title',
        'alt',
        'sort_order',
        'is_featured',
        'is_external',
        'order'
    ];
    
    protected $casts = [
        'is_featured' => 'boolean',
        'is_external' => 'boolean',
        'sort_order' => 'integer',
        'order' => 'integer'
    ];
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
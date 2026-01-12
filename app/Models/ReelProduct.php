<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReelProduct extends Model
{
    protected $fillable = [
        'reel_id',
        'vendor_id',
        'product_id',
        'ticket_id',
        'product_type',
        'title',
        'subtitle',
        'description',
        'cta_label',
        'price',
        'currency',
        'inventory',
        'max_per_user',
        'sale_starts_at',
        'sale_ends_at',
        'status',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'sale_starts_at' => 'datetime',
        'sale_ends_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function reel(): BelongsTo
    {
        return $this->belongsTo(Reel::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}

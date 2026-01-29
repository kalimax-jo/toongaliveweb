<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToongaStockMovement extends Model
{
    protected $fillable = [
        'item_id',
        'type',
        'quantity',
        'unit_price',
        'order_number',
        'destination',
        'notes',
        'recorded_at',
        'performed_by',
        'performed_role',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(ToongaStockItem::class, 'item_id');
    }
}

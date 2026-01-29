<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ToongaStockItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'unit_price',
        'quantity',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(ToongaStockMovement::class, 'item_id');
    }
}

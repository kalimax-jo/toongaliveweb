<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorMilesSettings extends Model
{
    protected $fillable = [
        'vendor_id',
        'miles_percentage',
        'miles_cap',
        'is_active'
    ];

    protected $casts = [
        'miles_percentage' => 'decimal:2',
        'miles_cap' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
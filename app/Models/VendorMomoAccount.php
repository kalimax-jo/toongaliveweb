<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorMomoAccount extends Model
{
    protected $table = 'vendor_momo_accounts';

    protected $fillable = [
        'vendor_id', 'name', 'provider', 'phone', 'last4', 'is_default', 'meta'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'meta' => 'array',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}


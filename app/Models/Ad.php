<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ad extends Model
{
    protected $fillable = [
        'title',
        'vendor_id',
        'partner_id',
        'channels',
        'start_at',
        'end_at',
        'time_slots',
        'details',
        'status',
        'metrics',
        'is_active'
    ];

    protected $casts = [
        'channels' => 'array',
        'time_slots' => 'array',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'metrics' => 'array',
        'is_active' => 'boolean',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}

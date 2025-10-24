<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilesTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'batch_id',
        'type',
        'amount',
        'remaining_amount',
        'balance_after',
        'reference_type',
        'reference_id',
        'description',
        'expires_at',
        'is_expired'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'expires_at' => 'date',
        'is_expired' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(PartnerOffer::class, 'offer_id');
    }

    // Scopes
    public function scopeEarned($query)
    {
        return $query->where('type', 'earned');
    }

    public function scopeRedeemed($query)
    {
        return $query->where('type', 'redemption');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    // New scopes for batch management
    public function scopeAvailable($query)
    {
        return $query->where('type', 'earned')
                    ->where('remaining_amount', '>', 0)
                    ->where('is_expired', false);
    }
    
    public function scopeExpired($query)
    {
        return $query->where('is_expired', true);
    }
    
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('type', 'earned')
                    ->where('remaining_amount', '>', 0)
                    ->where('is_expired', false)
                    ->where('expires_at', '<=', now()->addDays($days));
    }
    
    public function scopeFifoOrder($query)
    {
        return $query->orderBy('expires_at', 'asc')
                    ->orderBy('created_at', 'asc');
    }
}

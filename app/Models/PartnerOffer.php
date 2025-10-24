<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerOffer extends Model
{
    protected $fillable = [
        'partner_id',
        'title',
        'description',
        'miles_required',
        'value',
        'quantity_available',
        'quantity_redeemed',
        'starts_at',
        'expires_at',
        'image',
        'status'
    ];

    protected $casts = [
        'miles_required' => 'decimal:2',
        'value' => 'decimal:2',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function milesTransactions()
    {
        return $this->hasMany(MilesTransaction::class, 'offer_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'active')
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->where(function($q) {
                $q->whereNull('quantity_available')
                  ->orWhereRaw('quantity_available > quantity_redeemed');
            });
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'active':
                return ['text' => 'Active', 'class' => 'bg-green-100 text-green-800'];
            case 'inactive':
                return ['text' => 'Inactive', 'class' => 'bg-gray-100 text-gray-800'];
            default:
                return ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'];
        }
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at && $this->expires_at <= now();
    }

    public function getIsExpiringSoonAttribute()
    {
        return $this->expires_at && $this->expires_at <= now()->addDays(7) && $this->expires_at > now();
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->miles_required || !$this->value) return 0;
        
        // Get the actual value of miles in RWF
        $milesValue = $this->miles_required * \App\Models\Setting::get('miles_to_currency_rate', 10.00);
        if ($this->value <= $milesValue) return 0;
        
        return round((($this->value - $milesValue) / $this->value) * 100);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partner extends Model
{
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'description',
        'website',
        'logo',
        'status',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function offers(): HasMany
    {
        return $this->hasMany(PartnerOffer::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function milesTransactions(): HasMany
    {
        return $this->hasMany(MilesTransaction::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Accessors
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'approved':
                return ['text' => 'Approved', 'class' => 'bg-green-100 text-green-800'];
            case 'pending':
                return ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'];
            case 'rejected':
                return ['text' => 'Rejected', 'class' => 'bg-red-100 text-red-800'];
            default:
                return ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'];
        }
    }

    public function getTotalOffersAttribute()
    {
        return $this->offers()->count();
    }

    public function getActiveOffersAttribute()
    {
        return $this->offers()->where('status', 'active')->count();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\VendorMomoAccount;


class Vendor extends Model
{
    protected $appends = [
        'has_momo_payout',
        'preferred_momo',
        'logo_url',
    ];
    protected $fillable = [
        'user_id',
        'category_id',
        'business_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'description',
        'website',
        'restaurant_enabled',
        'logo',
        'commission_rate',
        'reward_type',
        'status',
        'total_sales',
        'total_commission',
        'bank_details',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'bank_details' => 'array',
        'total_sales' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'approved_at' => 'datetime',
        'restaurant_enabled' => 'boolean',
    ];
    
    // Add a name accessor to make it compatible with code that expects a name attribute
    public function getNameAttribute()
    {
        return $this->business_name;
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Many-to-many relationship with categories
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'vendor_categories')
            ->withPivot(['commission_rate', 'reward_type', 'is_primary'])
            ->withTimestamps();
    }

    // Get primary category
    public function primaryCategory(): BelongsToMany
    {
        return $this->categories()->wherePivot('is_primary', true);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function followerRecords(): HasMany
    {
        return $this->hasMany(VendorFollow::class, 'vendor_id', 'user_id');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'vendor_follows',
            'vendor_id',
            'user_id',
            'user_id',
            'id'
        )->withTimestamps();
    }

    // Contract relationship
    public function contract(): HasOne
    {
        return $this->hasOne(VendorContract::class);
    }

    public function restaurantProfile(): HasOne
    {
        return $this->hasOne(RestaurantProfile::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(VendorContract::class);
    }

    // Helper methods
    public function getActiveProductsCount(): int
    {
        // Use Product scope which adapts to available status column
        return $this->products()->whereProductStatus('active')->count();
    }

    public function getTotalRevenue(): float
    {
        return $this->orders()
            ->where('payment_status', 'paid')
            ->sum('total_amount');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    

    public function hasMomoPayoutDetails(): bool
    {
        return $this->preferredMomoMsisdn() !== null;
    }

    // Vendor mobile money accounts
    public function momoAccounts(): HasMany
    {
        return $this->hasMany(VendorMomoAccount::class);
    }

    // Preferred MSISDN resolution: vendor-specific MoMo account only (no user fallback)
    public function preferredMomoMsisdn(): ?string
    {
        // Vendor-specific momo account only
        $account = $this->momoAccounts()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->first();
        if ($account && !empty($account->phone)) {
            return preg_replace('/\D+/', '', $account->phone);
        }
        return null;
    }

    // Accessors for frontend convenience
    public function getHasMomoPayoutAttribute(): bool
    {
        return $this->hasMomoPayoutDetails();
    }

    public function getPreferredMomoAttribute(): ?string
    {
        return $this->preferredMomoMsisdn();
    }

    // Normalized logo URL for frontend usage
    public function getLogoUrlAttribute(): ?string
    {
        $logo = $this->logo ?? null;
        if (!$logo) return null;
        if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')) {
            return $logo;
        }
        $path = ltrim($logo, '/');
        if (str_starts_with($path, 'storage/')) {
            return '/' . $path;
        }
        return asset('storage/' . $path);
    }
}

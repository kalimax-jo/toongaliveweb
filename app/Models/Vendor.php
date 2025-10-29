<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\UserMomoAccount;


class Vendor extends Model
{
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

    // Contract relationship
    public function contract(): HasOne
    {
        return $this->hasOne(VendorContract::class);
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

    public function preferredMomoMsisdn(): ?string
    {
        $user = $this->user;

        if ($user) {
            $account = UserMomoAccount::where('user_id', $user->id)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->first();

            if ($account && !empty($account->phone)) {
                return preg_replace('/\D+/', '', $account->phone);
            }
        }

        if (!empty($this->phone)) {
            return preg_replace('/\D+/', '', $this->phone);
        }

        if ($user && !empty($user->phone)) {
            return preg_replace('/\D+/', '', $user->phone);
        }

        return null;
    }

    public function hasMomoPayoutDetails(): bool
    {
        return $this->preferredMomoMsisdn() !== null;
    }
}

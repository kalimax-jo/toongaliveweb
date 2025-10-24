<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Helpers\CurrencyHelper;
use App\Services\MilesService;

class UserMiles extends Model
{
    protected $fillable = [
        'user_id',
        'total_miles',
        'available_miles',
        'used_miles',
        'expired_miles'
    ];

    protected $casts = [
        'total_miles' => 'decimal:2',
        'available_miles' => 'decimal:2',
        'used_miles' => 'decimal:2',
        'expired_miles' => 'decimal:2',
    ];

    /**
     * Get the user that owns the miles
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user has sufficient miles for redemption
     */
    public function hasSufficientMiles($amount): bool
    {
        return $this->available_miles >= $amount;
    }

    /**
     * Get the cash value of available miles in default currency (RWF)
     */
    public function getCashValueAttribute(): string
    {
        $rate = Setting::get('miles_to_currency_rate', 10.00);
        $amount = $this->available_miles * $rate;
        return CurrencyHelper::format($amount);
    }

    /**
     * Add miles to the user account using the new batch system
     */
    public function addMiles($amount, $description = null, $referenceType = 'manual', $referenceId = null): bool
    {
        $milesService = new MilesService();
        return $milesService->addMiles($this->user_id, $amount, $description, $referenceType, $referenceId);
    }

    /**
     * Deduct miles from the user account using FIFO logic
     */
    public function deductMiles($amount, $description = null, $referenceType = 'manual', $referenceId = null): bool
    {
        $milesService = new MilesService();
        return $milesService->redeemMiles($this->user_id, $amount, $description, $referenceType, $referenceId);
    }

    /**
     * Get miles transactions for this user
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(MilesTransaction::class, 'user_id', 'user_id');
    }
    
    /**
     * Get available mile batches for this user
     */
    public function availableBatches()
    {
        $milesService = new MilesService();
        return $milesService->getUserMileBatches($this->user_id);
    }
    
    /**
     * Get miles expiration summary
     */
    public function getExpirationSummary()
    {
        $milesService = new MilesService();
        return $milesService->getMilesExpirationSummary($this->user_id);
    }
    
    /**
     * Get miles expiring soon (within 30 days)
     */
    public function getMilesExpiringSoon()
    {
        return MilesTransaction::where('user_id', $this->user_id)
            ->available()
            ->expiringSoon(30)
            ->sum('remaining_amount');
    }
    
    /**
     * Check if user has miles expiring soon
     */
    public function hasMilesExpiringSoon($days = 30): bool
    {
        return MilesTransaction::where('user_id', $this->user_id)
            ->available()
            ->expiringSoon($days)
            ->exists();
    }
}

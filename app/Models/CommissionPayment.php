<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionPayment extends Model
{
    protected $fillable = [
        'payment_id',
        'commission_type',
        'commission_rate',
        'base_amount',
        'commission_amount',
        'calculation_method',
        'calculation_details',
        'period_start',
        'period_end',
        'transaction_count',
        'notes'
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'calculation_details' => 'array',
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    // Constants
    const TYPE_PLATFORM_FEE = 'platform_fee';
    const TYPE_REFERRAL_BONUS = 'referral_bonus';
    const TYPE_PERFORMANCE_BONUS = 'performance_bonus';

    const METHOD_PERCENTAGE = 'percentage';
    const METHOD_FIXED = 'fixed';
    const METHOD_TIERED = 'tiered';

    // Relationships
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    // Accessors
    public function getCommissionTypeBadgeAttribute()
    {
        return match($this->commission_type) {
            self::TYPE_PLATFORM_FEE => ['text' => 'Platform Fee', 'class' => 'bg-blue-100 text-blue-800'],
            self::TYPE_REFERRAL_BONUS => ['text' => 'Referral Bonus', 'class' => 'bg-green-100 text-green-800'],
            self::TYPE_PERFORMANCE_BONUS => ['text' => 'Performance Bonus', 'class' => 'bg-purple-100 text-purple-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getCalculationMethodBadgeAttribute()
    {
        return match($this->calculation_method) {
            self::METHOD_PERCENTAGE => ['text' => 'Percentage', 'class' => 'bg-yellow-100 text-yellow-800'],
            self::METHOD_FIXED => ['text' => 'Fixed Amount', 'class' => 'bg-green-100 text-green-800'],
            self::METHOD_TIERED => ['text' => 'Tiered', 'class' => 'bg-purple-100 text-purple-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getFormattedCommissionRateAttribute()
    {
        if ($this->calculation_method === self::METHOD_PERCENTAGE) {
            return $this->commission_rate . '%';
        }
        return 'RWF ' . number_format($this->commission_rate, 2);
    }

    public function getFormattedBaseAmountAttribute()
    {
        return 'RWF ' . number_format($this->base_amount, 2);
    }

    public function getFormattedCommissionAmountAttribute()
    {
        return 'RWF ' . number_format($this->commission_amount, 2);
    }

    // Static methods
    public static function getCommissionTypes()
    {
        return [
            self::TYPE_PLATFORM_FEE => 'Platform Fee',
            self::TYPE_REFERRAL_BONUS => 'Referral Bonus',
            self::TYPE_PERFORMANCE_BONUS => 'Performance Bonus',
        ];
    }

    public static function getCalculationMethods()
    {
        return [
            self::METHOD_PERCENTAGE => 'Percentage',
            self::METHOD_FIXED => 'Fixed Amount',
            self::METHOD_TIERED => 'Tiered',
        ];
    }
}

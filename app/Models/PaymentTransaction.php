<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'payment_id',
        'transaction_type',
        'amount',
        'currency',
        'status',
        'description',
        'reference_number',
        'external_transaction_id',
        'transaction_data',
        'processed_at',
        'failure_reason'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_data' => 'array',
        'processed_at' => 'datetime',
    ];

    // Constants
    const TYPE_DEBIT = 'debit';
    const TYPE_CREDIT = 'credit';
    const TYPE_REFUND = 'refund';
    const TYPE_ADJUSTMENT = 'adjustment';

    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';

    // Relationships
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
            self::STATUS_COMPLETED => ['text' => 'Completed', 'class' => 'bg-green-100 text-green-800'],
            self::STATUS_FAILED => ['text' => 'Failed', 'class' => 'bg-red-100 text-red-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getTypeBadgeAttribute()
    {
        return match($this->transaction_type) {
            self::TYPE_DEBIT => ['text' => 'Debit', 'class' => 'bg-red-100 text-red-800'],
            self::TYPE_CREDIT => ['text' => 'Credit', 'class' => 'bg-green-100 text-green-800'],
            self::TYPE_REFUND => ['text' => 'Refund', 'class' => 'bg-blue-100 text-blue-800'],
            self::TYPE_ADJUSTMENT => ['text' => 'Adjustment', 'class' => 'bg-purple-100 text-purple-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    // Methods
    public function generateReferenceNumber()
    {
        $prefix = match($this->transaction_type) {
            self::TYPE_DEBIT => 'TXN-D',
            self::TYPE_CREDIT => 'TXN-C',
            self::TYPE_REFUND => 'TXN-R',
            self::TYPE_ADJUSTMENT => 'TXN-A',
            default => 'TXN',
        };
        
        return $prefix . date('ymd') . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    // Static methods
    public static function getTransactionTypes()
    {
        return [
            self::TYPE_DEBIT => 'Debit',
            self::TYPE_CREDIT => 'Credit',
            self::TYPE_REFUND => 'Refund',
            self::TYPE_ADJUSTMENT => 'Adjustment',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Payment extends Model
{
    protected $fillable = [
        'payment_type',
        'reference_number',
        'user_id',
        'vendor_id',
        'partner_id',
        'order_id',
        'amount',
        'currency',
        'status',
        'payment_method',
        'description',
        'metadata',
        'processed_at',
        'completed_at',
        'failure_reason',
        'external_reference'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected $appends = [
        'status_badge',
        'payment_type_badge',
        'recipient_name',
        'formatted_amount',
        'can_be_processed',
        'can_be_cancelled',
    ];

    // Constants
    const TYPE_ORDER = 'order';
    const TYPE_EXPERIENCE = 'experience';
    const TYPE_CASHBACK = 'cashback';
    const TYPE_COMMISSION = 'commission';
    const TYPE_VENDOR_SHARE = 'vendor_share';

    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    const METHOD_MOBILE_MONEY = 'mobile_money';
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    const METHOD_CASH = 'cash';

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function commissionPayment(): HasOne
    {
        return $this->hasOne(CommissionPayment::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(PaymentStatusLog::class);
    }

    protected static function booted(): void
    {
        // Ensure a unique reference number is present before insert
        static::creating(function (self $payment) {
            if (empty($payment->reference_number)) {
                $prefix = match($payment->payment_type) {
                    self::TYPE_CASHBACK => 'CB',
                    self::TYPE_COMMISSION => 'COM',
                    self::TYPE_VENDOR_SHARE => 'VS',
                    default => 'PAY',
                };
                $payment->reference_number = $prefix . date('ymdHis') . Str::upper(Str::random(5));
            }
        });

        static::created(function (self $payment) {
            if (Schema::hasTable('payment_status_logs')) {
                $payment->statusLogs()->create([
                    'from_status' => null,
                    'to_status' => $payment->status,
                    'context' => 'created',
                    'message' => 'Payment created',
                    'metadata' => null,
                ]);
            }
        });
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('payment_type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeCashback($query)
    {
        return $query->where('payment_type', self::TYPE_CASHBACK);
    }

    public function scopeCommission($query)
    {
        return $query->where('payment_type', self::TYPE_COMMISSION);
    }

    public function scopeVendorShare($query)
    {
        return $query->where('payment_type', self::TYPE_VENDOR_SHARE);
    }

    public function scopeOrderPayments($query)
    {
        return $query->where('payment_type', self::TYPE_ORDER);
    }

    // Accessors & Mutators
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
            self::STATUS_PROCESSING => ['text' => 'Processing', 'class' => 'bg-blue-100 text-blue-800'],
            self::STATUS_COMPLETED => ['text' => 'Completed', 'class' => 'bg-green-100 text-green-800'],
            self::STATUS_FAILED => ['text' => 'Failed', 'class' => 'bg-red-100 text-red-800'],
            self::STATUS_CANCELLED => ['text' => 'Cancelled', 'class' => 'bg-gray-100 text-gray-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getPaymentTypeBadgeAttribute()
    {
        return match($this->payment_type) {
            self::TYPE_CASHBACK => ['text' => 'Cashback', 'class' => 'bg-purple-100 text-purple-800'],
            self::TYPE_COMMISSION => ['text' => 'Commission', 'class' => 'bg-blue-100 text-blue-800'],
            self::TYPE_VENDOR_SHARE => ['text' => 'Vendor Share', 'class' => 'bg-green-100 text-green-800'],
            self::TYPE_ORDER => ['text' => 'Order Payment', 'class' => 'bg-indigo-100 text-indigo-800'],
            self::TYPE_EXPERIENCE => ['text' => 'Experience Payment', 'class' => 'bg-emerald-100 text-emerald-800'],
            default => ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getRecipientNameAttribute()
    {
        switch ($this->payment_type) {
            case self::TYPE_ORDER:
                return $this->user ? $this->user->name : 'Unknown Customer';
            case self::TYPE_CASHBACK:
                return $this->user ? $this->user->name : 'Unknown User';
            case self::TYPE_VENDOR_SHARE:
                return $this->vendor ? $this->vendor->business_name : 'Unknown Vendor';
            case self::TYPE_COMMISSION:
                return $this->partner ? $this->partner->company_name : 'Toonga Platform';
            default:
                return 'Unknown Recipient';
        }
    }

    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    public function getCanBeProcessedAttribute(): bool
    {
        return $this->canBeProcessed();
    }

    public function getCanBeCancelledAttribute(): bool
    {
        return $this->canBeCancelled();
    }

    // Methods
    public function generateReferenceNumber()
    {
        $prefix = match($this->payment_type) {
            self::TYPE_CASHBACK => 'CB',
            self::TYPE_COMMISSION => 'COM',
            self::TYPE_VENDOR_SHARE => 'VS',
            default => 'PAY',
        };
        
        return $prefix . date('ymd') . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    public function markAsProcessing()
    {
        $previous = $this->status;
        $this->update([
            'status' => self::STATUS_PROCESSING,
            'processed_at' => now()
        ]);
        $this->logStatusChange($previous, self::STATUS_PROCESSING, 'markAsProcessing');
    }

    public function markAsCompleted(?string $message = null, array $metadata = [])
    {
        $previous = $this->status;
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now()
        ]);
        $this->logStatusChange($previous, self::STATUS_COMPLETED, 'markAsCompleted', $message, $metadata);
    }

    public function markAsFailed($reason = null, array $metadata = [])
    {
        $previous = $this->status;
        $this->update([
            'status' => self::STATUS_FAILED,
            'failure_reason' => $reason
        ]);
        $this->logStatusChange($previous, self::STATUS_FAILED, 'markAsFailed', $reason, $metadata);
    }

    public function canBeProcessed()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PROCESSING]);
    }

    // Static methods
    public static function getPaymentTypes()
    {
        return [
            self::TYPE_CASHBACK => 'Client Cashback',
            self::TYPE_COMMISSION => 'Toonga Commission',
            self::TYPE_VENDOR_SHARE => 'Vendor Share',
            self::TYPE_ORDER => 'Customer Order Payment',
        ];
    }

    public static function getPaymentStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    public static function getPaymentMethods()
    {
        return [
            self::METHOD_MOBILE_MONEY => 'Mobile Money',
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
            self::METHOD_CASH => 'Cash',
        ];
    }

    protected function logStatusChange(?string $from, string $to, ?string $context = null, ?string $message = null, array $metadata = []): void
    {
        if (!Schema::hasTable('payment_status_logs')) {
            return;
        }

        $this->statusLogs()->create([
            'from_status' => $from,
            'to_status' => $to,
            'context' => $context,
            'message' => $message,
            'metadata' => empty($metadata) ? null : $metadata,
        ]);
    }
}

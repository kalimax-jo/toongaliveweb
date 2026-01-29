<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'vendor_id',
        'category_id',
        'currency_id',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'order_number',
        'total_amount',
        'commission_rate',
        'commission_amount',
        'vendor_amount',
        'toonga_amount',
        'reward_type',
        'reward_amount',
        'cashback_amount',
        'status',
        'payment_status',
        'payment_method',
        'payment_transaction_id',
        'payment_reference',
        'billing_address',
        'shipping_address',
        'notes',
        'pickup_status',
        'picked_up_at',
        'delivery_confirmed_at',
        'delivery_confirmed_by',
        'delivery_bonus_base',
        'delivery_bonus_final',
        'delivery_bonus_deductions',
        'delivery_bonus_max_minutes',
        'delivery_bonus_deduct_interval_minutes',
        'delivery_bonus_deduct_amount',
        'delivery_pay_base',
        'delivery_pay_final',
        'driver_name',
        'driver_phone',
        'driver_id',
        'delivery_qr_token',
        'delivery_request_status',
        'delivery_requested_at',
        'delivery_requested_by',
        'delivery_request_note',
        'delivery_approved_at',
        'delivery_approved_by',
        'delivery_rejected_at',
        'delivery_rejected_by',
        'delivery_assigned_at',
        'invoice_path',
        'invoice_generated_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'vendor_amount' => 'decimal:2',
        'toonga_amount' => 'decimal:2',
        'reward_amount' => 'decimal:2',
        'cashback_amount' => 'decimal:2',
        'billing_address' => 'array',
        'shipping_address' => 'array',
        'picked_up_at' => 'datetime',
        'delivery_confirmed_at' => 'datetime',
        'delivery_confirmed_by' => 'integer',
        'delivery_bonus_base' => 'decimal:2',
        'delivery_bonus_final' => 'decimal:2',
        'delivery_bonus_deductions' => 'integer',
        'delivery_bonus_max_minutes' => 'integer',
        'delivery_bonus_deduct_interval_minutes' => 'integer',
        'delivery_bonus_deduct_amount' => 'decimal:2',
        'delivery_pay_base' => 'decimal:2',
        'delivery_pay_final' => 'decimal:2',
        'driver_id' => 'integer',
        'delivery_requested_at' => 'datetime',
        'delivery_approved_at' => 'datetime',
        'delivery_rejected_at' => 'datetime',
        'delivery_assigned_at' => 'datetime',
        'delivery_requested_by' => 'integer',
        'delivery_approved_by' => 'integer',
        'delivery_rejected_by' => 'integer',
        'invoice_generated_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper methods
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public function getFormattedTotal(): string
    {
        return '₦' . number_format($this->total_amount, 2);
    }
}

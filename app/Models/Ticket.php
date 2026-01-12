<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'event_id',
        'reel_id',
        'ticket_name',
        'ticket_type',
        'ticket_class',
        'seat_mode',
        'description',
        'price',
        'fee',
        'currency',
        'quantity_available',
        'max_per_user',
        'event_date',
        'event_start_time',
        'event_end_time',
        'entry_start_time',
        'entry_end_time',
        'venue_name',
        'address',
        'latitude',
        'longitude',
        'is_vip_table',
        'table_number',
        'number_of_seats',
        'includes_bottles',
        'table_zone',
        'perks',
        'qr_code',
        'barcode',
        'unique_ticket_code',
        'is_scanned',
        'scanned_at',
        'scanned_by',
        'user_id',
        'buyer_name',
        'buyer_phone',
        'buyer_email',
        'payment_reference',
        'payment_status',
        'payment_method',
        'amount_paid',
        'commission_percentage',
        'vendor_share',
        'toonga_share',
        'miles_earned',
        'miles_rate',
        'ticket_image',
        'event_banner',
        'event_video_url',
        'notify_event_update',
        'notify_cancellation',
        'notify_reminder_sent',
        'status',
        'is_refundable',
        'refund_policy',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_start_time' => 'datetime:H:i:s',
        'event_end_time' => 'datetime:H:i:s',
        'entry_start_time' => 'datetime:H:i:s',
        'entry_end_time' => 'datetime:H:i:s',
        'fee' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_vip_table' => 'boolean',
        'includes_bottles' => 'boolean',
        'perks' => 'array',
        'is_scanned' => 'boolean',
        'scanned_at' => 'datetime',
        'notify_event_update' => 'boolean',
        'notify_cancellation' => 'boolean',
        'notify_reminder_sent' => 'boolean',
        'is_refundable' => 'boolean',
    ];

    public function reel(): BelongsTo
    {
        return $this->belongsTo(Reel::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scannedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(TicketSeat::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSeat extends Model
{
    protected $fillable = [
        'ticket_id',
        'seat_label',
        'seat_class',
        'seat_price',
        'zone',
        'row',
        'is_reserved',
        'reserved_until',
        'is_sold',
        'order_item_id',
        'metadata',
    ];

    protected $casts = [
        'is_reserved' => 'boolean',
        'reserved_until' => 'datetime',
        'is_sold' => 'boolean',
        'metadata' => 'array',
        'seat_price' => 'decimal:2',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesTicket extends Model
{
    protected $fillable = [
        'subject',
        'description',
        'priority',
        'status',
        'requester_type',
        'requester_id',
        'requester_name',
        'requester_email',
        'vendor_id',
        'partner_id',
        'user_id',
        'assigned_to',
        'closed_at',
        'ticket_number',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(SalesTicketComment::class, 'ticket_id');
    }

    protected static function booted()
    {
        static::creating(function (SalesTicket $ticket) {
            if (empty($ticket->ticket_number)) {
                $prefix = match (strtolower($ticket->requester_type)) {
                    'vendor' => 'ISSUE/VENDOR',
                    'partner' => 'ISSUE/PARTNER',
                    'client' => 'ISSUE/CLIENT',
                    'admin' => 'ISSUE/ADMIN',
                    default => 'ISSUE/SALE',
                };

                $latestId = SalesTicket::max('id') + 1;
                $ticket->ticket_number = sprintf('%s/%02d', $prefix, $latestId);
            }
        });
    }
}

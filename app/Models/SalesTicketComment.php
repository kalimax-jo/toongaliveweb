<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesTicketComment extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'author_name',
        'author_role',
        'body',
        'screenshot_path',
    ];

    protected $appends = ['screenshot_url'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SalesTicket::class, 'ticket_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getScreenshotUrlAttribute(): ?string
    {
        if (!$this->screenshot_path) {
            return null;
        }

        return \Storage::disk('public')->url($this->screenshot_path);
    }
}

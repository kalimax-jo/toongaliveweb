<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushNotification extends Model
{
    protected $table = 'notifications';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'notifiable_id',
        'notifiable_type',
        'user_id',
        'title',
        'body',
        'type',
        'category',
        'data',
        'sent_at',
        'read_at',
        'status',
        'channel',
        'audience',
        'platform',
        'min_version',
        'target_role',
        'target_user_ids',
        'image_url',
    ];

    protected $casts = [
        'data' => 'array',
        'target_user_ids' => 'array',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

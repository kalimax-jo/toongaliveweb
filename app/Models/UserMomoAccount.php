<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMomoAccount extends Model
{
    protected $table = 'user_momo_accounts';

    protected $fillable = [
        'user_id', 'name', 'provider', 'phone', 'last4', 'is_default', 'meta'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

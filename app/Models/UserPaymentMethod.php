<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPaymentMethod extends Model
{
    protected $fillable = [
        'user_id', 'type', 'provider', 'account_name', 'account_number',
        'last4', 'brand', 'is_default', 'meta',
        // additional fields
        'expiry_month', 'expiry_year', 'token', 'masked', 'bank_code', 'country',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'meta' => 'array',
    ];
}


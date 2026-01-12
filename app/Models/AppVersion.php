<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppVersion extends Model
{
    public const PLATFORM_ANDROID = 'android';
    public const PLATFORM_IOS = 'ios';

    protected $fillable = [
        'platform',
        'min_supported_version',
        'latest_version',
        'store_url',
        'update_message',
    ];

    protected $casts = [
        'platform' => 'string',
        'min_supported_version' => 'string',
        'latest_version' => 'string',
        'store_url' => 'string',
        'update_message' => 'string',
    ];
}

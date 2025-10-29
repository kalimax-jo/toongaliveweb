<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        // Use web route (has sessions) by default; env can override
        'redirect' => env('GOOGLE_REDIRECT_URL', env('APP_URL') . '/auth/google/callback'),
    ],

    'momo' => [
        'environment' => env('MOMO_ENVIRONMENT', 'sandbox'),
        'target_environment' => env('MOMO_TARGET_ENVIRONMENT', 'sandbox'),
        'currency' => env('MOMO_CURRENCY', 'EUR'),
        'callback_url' => env('MOMO_CALLBACK_URL'),
        'simulate_success' => filter_var(env('MOMO_SIMULATE_SUCCESS', false), FILTER_VALIDATE_BOOLEAN),
        'collection' => [
            'primary_key' => env('MOMO_COLLECTION_PRIMARY_KEY'),
            'user_id' => env('MOMO_COLLECTION_USER_ID'),
            'api_key' => env('MOMO_COLLECTION_API_KEY'),
            'auth' => env('MOMO_COLLECTION_AUTH'),
            'base_url' => rtrim(env('MOMO_COLLECTION_BASE_URL', ''), '/'),
        ],
        'disbursement' => [
            'primary_key' => env('MOMO_DISBURSEMENT_PRIMARY_KEY'),
            'user_id' => env('MOMO_DISBURSEMENT_USER_ID'),
            'api_key' => env('MOMO_DISBURSEMENT_API_KEY'),
            'auth' => env('MOMO_DISBURSEMENT_AUTH'),
            'base_url' => rtrim(env('MOMO_DISBURSEMENT_BASE_URL', ''), '/'),
        ],
    ],

];

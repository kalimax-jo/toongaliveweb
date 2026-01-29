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

    'firebase' => [
        'project_id' => env('FIREBASE_PROJECT_ID'),
        'client_email' => env('FIREBASE_CLIENT_EMAIL'),
        'private_key' => env('FIREBASE_PRIVATE_KEY'),
        'credentials_path' => env('FIREBASE_CREDENTIALS_PATH', storage_path('app/firebase-service-account.json')),
    ],

    'apns' => [
        'key_id' => env('APNS_KEY_ID'),
        'team_id' => env('APNS_TEAM_ID'),
        'bundle_id' => env('APNS_BUNDLE_ID'),
        'key_path' => env('APNS_KEY_PATH', storage_path('app/apns.p8')),
    ],

    // Legacy server-key support (kept for backward compatibility)
    'fcm' => [
        'server_key' => env('FCM_SERVER_KEY'),
    ],

    'momo' => [
        'primary_key' => env('MOMO_COLLECTION_PRIMARY_KEY'),
        'user_id' => env('MOMO_COLLECTION_USER_ID'),
        'api_key' => env('MOMO_COLLECTION_API_KEY'),
        'auth' => env('MOMO_COLLECTION_AUTH'),
        'base_url' => env('MOMO_COLLECTION_BASE_URL'),
        'environment' => env('MOMO_COLLECTION_ENV', 'sandbox'),
        'currency' => env('MOMO_CURRENCY', 'RWF'),
        'callback_url' => env('MTN_CALLBACK_URL'),
        'callback_token' => env('MTN_CALLBACK_TOKEN'),
        'simulate_success' => env('MOMO_SIMULATE_SUCCESS', false),
        'ssl_verify' => env('MOMO_SSL_VERIFY', true),
        'ca_bundle' => env('MOMO_CA_BUNDLE'),
        'disbursement' => [
            'primary_key' => env('MOMO_DISBURSEMENT_PRIMARY_KEY'),
            'user_id' => env('MOMO_DISBURSEMENT_USER_ID'),
            'api_key' => env('MOMO_DISBURSEMENT_API_KEY'),
            'auth' => env('MOMO_DISBURSEMENT_AUTH'),
            'base_url' => env('MOMO_DISBURSEMENT_BASE_URL'),
        ],
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'duitku' => [
        'merchant_code' => env('DUITKU_MERCHANT', 'DS36573'),
        'api_key' => env('DUITKU_API', '02b6b330f5f9e502c72151458f0ac96a'),
        'sandbox' => env('DUITKU_SANDBOX', true),
        'callback_url' => env('DUITKU_CALLBACK_URL', 'http://localhost:8000/api/payment/duitku/callback'),
        'return_url' => env('DUITKU_RETURN_URL', 'http://localhost:8000/pesanan/selesai'),
    ],

    'wa_service' => [
        'driver' => env('WHATSAPP_DRIVER', env('META_WA_ACCESS_TOKEN') ? 'meta_cloud' : 'baileys'),
        'url' => env('WA_SERVICE_URL', 'http://localhost:8080'),
        'api_key' => env('WA_SERVICE_API_KEY', '429683C4C977415CAAFCCE10F7D57E11'),
        'default_instance' => env('WA_SERVICE_INSTANCE', 'razen_main'),
        'meta_cloud' => [
            'access_token' => env('META_WA_ACCESS_TOKEN', ''),
            'phone_number_id' => env('META_WA_PHONE_NUMBER_ID', ''),
            'waba_id' => env('META_WA_BUSINESS_ACCOUNT_ID', ''),
            'api_version' => env('META_WA_API_VERSION', 'v21.0'),
        ],
    ],

    'ai_service' => [
        'url' => env('AI_SERVICE_URL', 'http://localhost:8001'),
        'secret_key' => env('AI_SERVICE_SECRET_KEY', 'razen_ai_secret_random_token_98374827364'),
    ],

    'serper' => [
        'api_key' => env('SERPER_API_KEY', '46967f214333dfe2a95678c956b767a3c5c8a8e3'),
        'daily_limit' => env('SERPER_DAILY_LIMIT', 2500),
    ],

    'lead_discovery' => [
        'default' => env('LEAD_DISCOVERY_PROVIDER', 'serper'),
        'serper' => [
            'api_key' => env('SERPER_API_KEY', '46967f214333dfe2a95678c956b767a3c5c8a8e3'),
            'daily_limit' => env('SERPER_DAILY_LIMIT', 2500),
        ],
        'google_places' => [
            'api_key' => env('GOOGLE_PLACES_API_KEY', ''),
            'daily_limit' => env('GOOGLE_PLACES_DAILY_LIMIT', 500),
        ],
    ],
];

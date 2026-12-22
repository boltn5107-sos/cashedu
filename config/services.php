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

    // Africa's Talking — SMS pour l'Afrique
    'africastalking' => [
        'api_key'   => env('AT_API_KEY', ''),
        'username'  => env('AT_USERNAME', 'sandbox'),
        'sender_id' => env('AT_SENDER_ID', ''),
        'env'       => env('AT_ENV', 'sandbox'), // 'sandbox' | 'production'
    ],

    // MyMemory — traduction gratuite (fr ↔ ar, etc.)
    'mymemory' => [
        'email' => env('MYMEMORY_EMAIL', ''), // email optionnel → 10k chars/jour au lieu de 5k
    ],

    // DeepL — traduction premium (optionnel)
    'deepl' => [
        'key' => env('DEEPL_API_KEY', ''),
    ],

];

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

    'mtn_momo' => [
        'base_url'    => env('MTN_MOMO_BASE_URL', 'https://sandbox.momodeveloper.mtn.com'),
        'primary_key' => env('MTN_MOMO_PRIMARY_KEY'),
        'user_id'     => env('MTN_MOMO_USER_ID'),
        'api_key'     => env('MTN_MOMO_API_KEY'),
        'currency'    => env('MTN_MOMO_CURRENCY', 'XAF'),
    ],

    'airtel_money' => [
        'base_url'      => env('AIRTEL_MONEY_BASE_URL', 'https://openapi.airtel.africa'),
        'client_id'     => env('AIRTEL_MONEY_CLIENT_ID'),
        'client_secret' => env('AIRTEL_MONEY_CLIENT_SECRET'),
        'country'       => env('AIRTEL_MONEY_COUNTRY', 'CG'),
        'currency'      => env('AIRTEL_MONEY_CURRENCY', 'XAF'),
    ],

    'orange_money' => [
        'base_url'      => env('ORANGE_MONEY_BASE_URL', 'https://api.orange.com/orange-money-webpay/dev/v1'),
        'client_id'     => env('ORANGE_MONEY_CLIENT_ID'),
        'client_secret' => env('ORANGE_MONEY_CLIENT_SECRET'),
        'currency'      => env('ORANGE_MONEY_CURRENCY', 'XAF'),
    ],

];

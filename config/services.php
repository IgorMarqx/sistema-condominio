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

    /*
     * WhatsApp pela API nova do Gzappy (PongZap, https://docs.pongzap.com). A chave
     * (GZAPPY_API_KEY, `sk_live_…`) vale para a organização inteira; a instância é a conectada,
     * descoberta pela API. GZAPPY_URL, da API antiga, não é mais usada.
     */
    'gzappy' => [
        'api_url' => 'https://api.pongzap.com/v1',
        'api_key' => env('GZAPPY_API_KEY'),
        'timeout' => (int) env('GZAPPY_TIMEOUT', 15),
        'connect_timeout' => (int) env('GZAPPY_CONNECT_TIMEOUT', 5),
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

];

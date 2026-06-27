<?php

return [

    'client' => [
        'base_url'   => env('CRAFTPAY_BASE_URL', 'https://api.craftpay.pl'),
        'shop_uuid'  => env('CRAFTPAY_SHOP_UUID', ''),
        'api_secret' => env('CRAFTPAY_API_SECRET', ''),
        'timeout'    => (int) env('CRAFTPAY_TIMEOUT', 15),
    ],

    'gateway' => [
        'enabled'        => (bool) env('CRAFTPAY_GATEWAY_ENABLED', false),
        'api_key'        => env('CRAFTPAY_GATEWAY_API_KEY', ''),
        'webhook_header' => env('CRAFTPAY_WEBHOOK_HEADER', 'X-CraftPay-Signature'),
        'route_prefix'   => env('CRAFTPAY_ROUTE_PREFIX', 'api/craftpay'),
        'log_channel'    => env('CRAFTPAY_LOG_CHANNEL', 'stack'),
    ],

];

<?php

return [
    'miso' => [
        'client_id' => config('authorizer.client_id'),
        'client_secret' => env('MISO_CLIENT_SECRET'),
        'redirect' => env('MISO_REDIRECT_URI'),
        'base_uri' => env('BASE_URI'),

        'cache' => [
            'store' => env('MISO_CONFIG_CACHE_STORE'), // Use default store
        ]
    ],
];
<?php

return [
    'default' => env('AUTHORIZER_DRIVER', null),

    'client_id' => env('AUTHORIZER_CLIENT_ID'),

    'drivers' => [
        // Todo: Add more drivers
    ],

    'cache' => [
        'enabled' => env('AUTHORIZER_CACHE_ENABLED', false),
        'driver' => env('AUTHORIZER_CACHE_DRIVER', null),
        'tags' => ['authorizer'],
        'ttl' => env('AUTHORIZER_CACHE_TTL', 604800),
    ]
];
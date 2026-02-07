<?php

return [
    'default' => env('AUTHORIZER_DRIVER', 'database'),

    'client_id' => env('AUTHORIZER_CLIENT_ID'),

    'drivers' => [
        'database' => [
            'connection_name' => env('AUTHORIZER_CONNECTION_NAME', 'auth'),
            'memory_storage' => [
                'enabled' => env('AUTHORIZER_MEMORY_STORAGE_ENABLED', true),
                'size' => env('AUTHORIZER_MEMORY_STORAGE_SIZE', 100),
            ]
        ]
    ],

    'cache' => [
        'enabled' => env('AUTHORIZER_CACHE_ENABLED', false),
        'driver' => env('AUTHORIZER_CACHE_DRIVER', null),
        'tags' => ['authorizer'],
        'ttl' => env('AUTHORIZER_CACHE_TTL', 604800),
    ]
];
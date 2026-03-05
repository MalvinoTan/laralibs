<?php

use PsiMikroskil\Laralibs\Auth\Models\MisoAccessToken;
use PsiMikroskil\Laralibs\Auth\Models\User;

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Providers
    |--------------------------------------------------------------------------
    |
    | Here you may define the custom authentication providers for your
    | application.
    |
    */
    'providers' => [
        'jwt' => [
            'model' => User::class,
        ],
        'miso_access_token' => [
            'model' => MisoAccessToken::class,
        ]
    ]
];
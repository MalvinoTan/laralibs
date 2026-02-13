<?php

use PsiMikroskil\Laralibs\Auth\DeprecatedJwt;
use Tymon\JWTAuth\Facades\JWTAuth;

if (!function_exists('jwt')) {
    /**
     * Load jwt token and build it into JWT Object to decode and load the payload
     *
     * @param string $token
     * @return DeprecatedJwt
     */
    function jwt(string $token): DeprecatedJwt
    {
        return DeprecatedJwt::load($token);
    }
}

/**
 * Decode given token
 *
 * @param string $token
 * @return array
 * @deprecated Please use PsiMikroskil\Laralibs\Auth\JWT instead
 */
function jwt_decode(string $token): array
{
    return JWTAuth::setToken($token)->getPayload()->toArray();
}
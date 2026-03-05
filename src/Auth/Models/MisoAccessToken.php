<?php

namespace PsiMikroskil\Laralibs\Auth\Models;

class MisoAccessToken extends User
{
    /**
     * Return client id that will be used for authorizer action
     *
     * @return string
     */
    public function getAuthorizerClientId(): string
    {
        return config('authorizer.client_id');
    }
}
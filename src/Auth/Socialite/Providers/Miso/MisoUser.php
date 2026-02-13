<?php

namespace PsiMikroskil\Laralibs\Auth\Socialite\Providers\Miso;

use PsiMikroskil\Laralibs\Auth\Socialite\Contracts\HasSessionToken;
use Laravel\Socialite\Two\User;

class MisoUser extends User implements HasSessionToken
{
    /**
     * The refresh token that can be exchanged for a new access token.
     *
     * @var string
     */
    public string $sessionToken;

    /**
     * Set the number of seconds the access token is valid for.
     *
     * @param $sessionToken
     * @return $this
     */
    public function setSessionToken($sessionToken): static
    {
        $this->sessionToken = $sessionToken;

        return $this;
    }

    public function getSessionToken(): string
    {
        return $this->sessionToken;
    }
}
<?php

namespace PsiMikroskil\Laralibs\Auth\Traits;

trait CanAuthenticateUser
{
    public function getAuthIdentifierName(): string
    {
        return 'id_user_account';
    }

    public function getAuthIdentifier(): string
    {
        return $this->id_user_account;
    }

    public function getAuthPasswordName(): string
    {
        return 'password';
    }

    public function getAuthPassword(): null
    {
        return null;
    }

    public function getRememberToken(): string
    {
        return '';
    }

    public function setRememberToken($value)
    {
        // nothing
    }

    public function getRememberTokenName(): string
    {
        return '';
    }
}
<?php

namespace PsiMikroskil\Laralibs\Auth\Socialite\Contracts;

interface HasSessionToken
{
    public function getSessionToken(): string;
}
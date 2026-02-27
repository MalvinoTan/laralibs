<?php

namespace PsiMikroskil\Laralibs\Http\Contracts;

use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Auth\Contracts\AuthorizableUser;
use PsiMikroskil\Laralibs\Http\Request;

abstract class RequestEnforcer
{
    protected ?AuthorizableUser $user;

    abstract public function handle(Request $request): bool;

    public function __construct()
    {
        $this->user = Auth::user();
    }
}
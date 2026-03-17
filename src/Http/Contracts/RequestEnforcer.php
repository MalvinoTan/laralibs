<?php

namespace PsiMikroskil\Laralibs\Http\Contracts;

use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Auth\Contracts\AuthorizableUser;

/**
 * @deprecated There's no need to use this class anymore, since you can just use the contract interface instead
 * @see EnforcerContract
 */
abstract class RequestEnforcer implements EnforcerContract
{
    protected ?AuthorizableUser $user;

    public function __construct()
    {
        $this->user = Auth::user();
    }
}
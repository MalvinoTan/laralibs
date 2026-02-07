<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\Auth;

use PsiMikroskil\Laralibs\Database\Repositories\Auth\Traits\UserAuthorizerMethod;
use PsiMikroskil\Laralibs\Database\Repository;

class UserPermissionRepository extends Repository
{
    use UserAuthorizerMethod;

}
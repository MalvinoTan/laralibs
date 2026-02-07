<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\Auth;

use PsiMikroskil\Laralibs\Database\Repositories\Auth\Traits\RoleAuthorizerMethod;
use PsiMikroskil\Laralibs\Database\Repository;

class RolePermissionRepository extends Repository
{
    use RoleAuthorizerMethod;
}
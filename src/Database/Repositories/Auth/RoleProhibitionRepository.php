<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\Auth;

use PsiMikroskil\Laralibs\Database\Repositories\Auth\Traits\RoleAuthorizerMethod;
use PsiMikroskil\Laralibs\Database\Repository;

class RoleProhibitionRepository extends Repository
{
    use RoleAuthorizerMethod;
}
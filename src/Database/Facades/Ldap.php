<?php

namespace PsiMikroskil\Laralibs\Database\Facades;

use Illuminate\Support\Facades\Facade;
use PsiMikroskil\Laralibs\Database\Ldap as BaseClass;
use LDAP\Connection;
use LDAP\Result;

/**
 * @method static void close()
 * @method static bool userExist(string $username)
 * @method static mixed parse(int|null $id = null)
 * @method static Connection|null getConnection()
 * @method static Result|null getResult()
 * @method static BaseClass search(string $filter)
 * @method static bool bind(string $username, string $password)
 *
 * @see BaseClass
 */
class Ldap extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * This is the key that you will use to bind your Ldap class
     * into the Laravel service container.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return BaseClass::class;
    }
}

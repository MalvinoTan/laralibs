<?php

namespace PsiMikroskil\Laralibs\Authorizer\Facades;

use Illuminate\Support\Facades\Facade;
use PsiMikroskil\Laralibs\Authorizer\AuthorizerManager;
use PsiMikroskil\Laralibs\Authorizer\Contracts\AuthorizerDriver;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserRbacData;

/**
 * Authorizer
 * Authorization Library With RBAC and Inheritance Functionality
 *
 * @method static bool userHasAnyRoles(string $id_user, array $roles, ?string $client_id = null)
 * @method static bool userHasAnyPermissions(string $id_user, array $permissions, ?string $client_id = null)
 * @method static bool userHasRoles(string $id_user, array $roles, ?string $client_id = null)
 * @method static bool userHasPermissions(string $id_user, array $permissions, ?string $client_id = null)
 * @method static array getUserPermissions(string $id_user, ?string $client_id = null)
 * @method static array getUserRoles(string $id_user, ?string $client_id = null)
 * @method static bool supportsCache()
 * @method static void clearCache(?string $id_user = null, ?string $client_id = null)
 * @method static AuthorizerUserRbacData getUserRbacData(string $user_id, string $client_id):
 * @method static AuthorizerUserAccountData getUserAccountData(string $user_id):
 *
 * @see AuthorizerManager
 * @see AuthorizerDriver
 *
 * @version 2.0
 */
class Authorizer extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'authorizer';
    }
}
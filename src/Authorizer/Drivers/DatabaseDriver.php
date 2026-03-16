<?php

namespace PsiMikroskil\Laralibs\Authorizer\Drivers;

use Exception;
use PsiMikroskil\Laralibs\Authorizer\Contracts\AuthorizerDriver;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserRbacData;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithCache;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithInMemoryStorage;
use PsiMikroskil\Laralibs\Database\Models\Auth\UserAccount;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\RolePermissionRepository;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\RoleProhibitionRepository;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\UserPermissionRepository;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\UserProhibitionRepository;
use PsiMikroskil\Laralibs\Database\Repositories\UserRoles\PeranIndividuRepository;

class DatabaseDriver extends AuthorizerDriver
{
    use InteractsWithCache, InteractsWithInMemoryStorage;

    public function __construct(protected array $driver_configuration = [])
    {
    }

    /**
     * @throws \PsiMikroskil\Laralibs\Exception\Exception
     */
    public function getUserRbacData(string $user_id, string $client_id): AuthorizerUserRbacData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isMemoryStorageEnabled() && $this->getInMemoryStorageInstance()->rbacDataStored($user_id, $client_id)) {
            $results = $this->getInMemoryStorageInstance()->getUserRbacData($user_id, $client_id);
        } else {
            if ($enable_cache) {
                $results = $this->rememberUserRbacData($user_id, $client_id, fn() => $this->fetchUserRbacData($user_id, $client_id));
            } else {
                $results = $this->fetchUserRbacData($user_id, $client_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->getInMemoryStorageInstance()->storeRbacData($user_id, $client_id, $results);
            }
        }

        return AuthorizerUserRbacData::fromArray($results);
    }

    protected function fetchUserRbacData(string $user_id, string $client_id): array
    {
        $connection_name = $this->driver_configuration['connection_name'] ?? config('database.default');

        $peran_individu_repository = new PeranIndividuRepository('user_roles');
        $user_permission_repository = new UserPermissionRepository($connection_name);
        $user_prohibition_repository = new UserProhibitionRepository($connection_name);
        $role_permission_repository = new RolePermissionRepository($connection_name);
        $role_prohibition_repository = new RoleProhibitionRepository($connection_name);

        $direct_roles = $peran_individu_repository->findByIdUserAccount($user_id);
        $roles = $direct_roles->pluck('nama')->all();
        $direct_role_ids = $direct_roles->pluck('id')->all();
        $child_role_ids = $peran_individu_repository->findAllRoleDescendantIds($direct_role_ids, $connection_name);

        $user_permissions = $user_permission_repository
            ->findByIdUserAccount($user_id, $client_id)
            ->pluck('name')
            ->all();

        $user_prohibitions = $user_prohibition_repository
            ->findByIdUserAccount($user_id, $client_id)
            ->pluck('name')
            ->all();

        $all_user_roles = array_unique(array_merge($direct_role_ids, $child_role_ids));

        $role_permissions = $role_permission_repository
            ->findManyByManyRoleIds($all_user_roles, $client_id)
            ->pluck('name')
            ->all();

        $role_prohibitions = $role_prohibition_repository
            ->findManyByManyRoleIds($all_user_roles, $client_id)
            ->pluck('name')
            ->all();

        $all_permissions = array_unique(array_merge($role_permissions, $user_permissions));
        $all_prohibitions = array_unique(array_merge($user_prohibitions, $role_prohibitions));
        $permissions = array_diff($all_permissions, $all_prohibitions);

        return [
            'roles' => $roles,
            'permissions' => $permissions,
        ];
    }

    /**
     * @throws Exception
     */
    public function getUserAccountData(string $user_id): ?AuthorizerUserAccountData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isMemoryStorageEnabled() && $this->getInMemoryStorageInstance()->accountDataStored($user_id)) {
            $results = $this->getInMemoryStorageInstance()->getUserAccountData($user_id);
        } else {
            if ($enable_cache) {
                $results = $this->rememberUserAccountData($user_id, fn() => $this->fetchUserAccountData($user_id));
            } else {
                $results = $this->fetchUserAccountData($user_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->getInMemoryStorageInstance()->storeAccountData($user_id, $results);
            }
        }

        if (!is_array($results)) {
            return null;
        }

        return AuthorizerUserAccountData::fromArray($results);
    }

    protected function fetchUserAccountData(string $user_id): ?array
    {
        $user_data = UserAccount::find($user_id, [
            'id as id_user_account',
            'id_individu',
            'username_miso',
            'email_outlook'
        ]);

        return $user_data?->toArray();
    }

    public function clearCache(?string $user_id = null, ?string $client_id = null): void
    {
        $this->getInMemoryStorageInstance()->flush();

        parent::clearCache($user_id, $client_id);
    }
}
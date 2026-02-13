<?php

namespace PsiMikroskil\Laralibs\Authorizer\Drivers;

use PsiMikroskil\Laralibs\Authorizer\Contracts\AuthorizerDriver;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserData;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithCache;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithInMemoryStorage;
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

    public function getUserData(string $user_id, string $client_id): AuthorizerUserData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isUserDataStoredOnMemory($user_id, $client_id)) {
            $results = $this->getUserDataFromMemoryStorage($user_id, $client_id);
        } else {
            if ($enable_cache) {
                $results = $this->remember($user_id, $client_id, fn() => $this->fetchFromDatabase($user_id, $client_id));
            } else {
                $results = $this->fetchFromDatabase($user_id, $client_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->storeUserDataOnMemoryStorage($user_id, $client_id, $results);
            }
        }

        return new AuthorizerUserData(
            $results['roles'],
            $results['permissions'],
        );
    }

    protected function fetchFromDatabase(string $user_id, string $client_id): array
    {
        $connection_name = $this->driver_configuration['connection_name'] ?? config('database.default');

        $peran_individu_repository = new PeranIndividuRepository($connection_name);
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
     * @inheritDoc
     */
    public function clearCache(?string $user_id = null, ?string $client_id = null): void
    {
        $this->flushMemoryStorage();

        parent::clearCache($user_id, $client_id);
    }
}
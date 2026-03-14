<?php

namespace PsiMikroskil\Laralibs\Authorizer\DataTransferObjects;

use PsiMikroskil\Laralibs\Exception\Exception;

final readonly class AuthorizerUserRbacData
{
    public function __construct(protected array $roles, protected array $permissions)
    {
    }

    /**
     * @throws Exception
     */
    public static function fromArray(array $data): AuthorizerUserRbacData
    {
        if (!isset($data['roles']) || !isset($data['permissions'])) {
            throw new Exception('Invalid User RBAC Data');
        }

        return new self($data['roles'], $data['permissions']);
    }

    public function toArray(): array
    {
        return [
            'roles' => $this->roles,
            'permissions' => $this->permissions
        ];
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }
}
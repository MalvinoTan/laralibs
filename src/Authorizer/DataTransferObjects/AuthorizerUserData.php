<?php

namespace PsiMikroskil\Laralibs\Authorizer\DataTransferObjects;

final readonly class AuthorizerUserData
{
    public function __construct(protected array $roles, protected array $permissions)
    {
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
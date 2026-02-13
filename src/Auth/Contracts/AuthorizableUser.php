<?php

namespace PsiMikroskil\Laralibs\Auth\Contracts;

interface AuthorizableUser extends DeprecatedAuthorizableUser
{
    public function hasPermissions(array $permission): bool;

    public function hasRoles(array $role): bool;

    public function hasAnyPermissions(array $permission): bool;

    public function hasAnyRoles(array $role): bool;

    public function getAuthorizerClientId(): string;

    public function getPermissions(): array;

    public function getRoles(): array;
}
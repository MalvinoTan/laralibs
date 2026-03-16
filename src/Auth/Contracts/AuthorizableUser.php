<?php

namespace PsiMikroskil\Laralibs\Auth\Contracts;

use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;

interface AuthorizableUser extends DeprecatedAuthorizableUser
{
    public function hasPermissions(array $permission): bool;

    public function hasRoles(array $role): bool;

    public function hasAnyPermissions(array $permission): bool;

    public function hasAnyRoles(array $role): bool;

    public function getAuthorizerClientId(): string;

    public function getPermissions(): array;

    public function getRoles(): array;

    public function getAccountData(): ?AuthorizerUserAccountData;
}
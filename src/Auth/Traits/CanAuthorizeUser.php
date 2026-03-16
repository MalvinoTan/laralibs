<?php

namespace PsiMikroskil\Laralibs\Auth\Traits;

use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;
use PsiMikroskil\Laralibs\Authorizer\Facades\Authorizer;

trait CanAuthorizeUser
{
    use DeprecatedCanAuthorizeUser;

    public function hasPermissions(...$permissions): bool
    {
        return Authorizer::userHasPermissions($this->getAuthIdentifier(), $permissions, $this->getAuthorizerClientId());
    }

    public function getAuthorizerClientId(): string
    {
        return $this->client_id;
    }

    public function hasRoles(...$roles): bool
    {
        return Authorizer::userHasRoles($this->getAuthIdentifier(), $roles, $this->getAuthorizerClientId());
    }

    public function hasAnyPermissions(...$permissions): bool
    {
        return Authorizer::userHasAnyPermissions($this->getAuthIdentifier(), $permissions, $this->getAuthorizerClientId());
    }

    public function hasAnyRoles(...$roles): bool
    {
        return Authorizer::userHasAnyRoles($this->getAuthIdentifier(), $roles, $this->getAuthorizerClientId());
    }

    public function getPermissions(): array
    {
        return Authorizer::getUserPermissions($this->getAuthIdentifier(), $this->getAuthorizerClientId());
    }

    public function getRoles(): array
    {
        return Authorizer::getUserRoles($this->getAuthIdentifier(), $this->getAuthorizerClientId());
    }

    public function clearCache(): void
    {
        Authorizer::clearCache($this->getAuthIdentifierName(), $this->getAuthorizerClientId());
    }

    public function getAccountData(): ?AuthorizerUserAccountData
    {
        if (!$this->getAuthIdentifier()) {
            return null;
        }

        return Authorizer::getUserAccountData($this->getAuthIdentifier());
    }
}
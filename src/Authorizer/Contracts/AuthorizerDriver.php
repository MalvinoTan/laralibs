<?php

namespace PsiMikroskil\Laralibs\Authorizer\Contracts;

use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserRbacData;
use PsiMikroskil\Laralibs\Authorizer\Exceptions\CacheNotSupportedException;

abstract class AuthorizerDriver
{
    abstract public function getUserAccountData(string $user_id): ?AuthorizerUserAccountData;

    public function getUserPermissions(string $user_id, ?string $client_id = null): array
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->getUserRbacData($user_id, $client_id)->getPermissions();
    }

    protected function resolveDefaultClientId(): ?string
    {
        return config('authorizer.client_id');
    }

    abstract public function getUserRbacData(string $user_id, string $client_id): AuthorizerUserRbacData;

    public function getUserRoles(string $user_id, ?string $client_id = null): array
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->getUserRbacData($user_id, $client_id)->getRoles();
    }

    public function userHasAnyRoles(string $user_id, array $roles, ?string $client_id = null): bool
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->checkAny($roles, $this->getUserRbacData($user_id, $client_id)->getRoles());
    }

    private function checkAny(array $any_of, array $stored): bool
    {
        if (empty($any_of)) return false;
        return count(array_intersect($any_of, $stored)) > 0;
    }

    public function userHasAnyPermissions(string $user_id, array $permissions, ?string $client_id = null): bool
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->checkAny($permissions, $this->getUserRbacData($user_id, $client_id)->getPermissions());
    }

    public function userHasRoles(string $user_id, array $roles, ?string $client_id = null): bool
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->checkAll($roles, $this->getUserRbacData($user_id, $client_id)->getRoles());
    }

    private function checkAll(array $required, array $stored): bool
    {
        if (empty($required)) return true;
        return count(array_diff($required, $stored)) === 0;
    }

    public function userHasPermissions(string $user_id, array $permissions, ?string $client_id = null): bool
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        return $this->checkAll($permissions, $this->getUserRbacData($user_id, $client_id)->getPermissions());
    }

    /**
     * @param string|null $user_id
     * @param string|null $client_id
     * @return void
     * @throws CacheNotSupportedException
     */
    public function clearCache(?string $user_id = null, ?string $client_id = null): void
    {
        if (!$this->supportsCache() || !method_exists($this, 'forget')) {
            throw new CacheNotSupportedException();
        }

        $this->forget($user_id, $client_id);
    }

    public function supportsCache(): bool
    {
        return false;
    }
}
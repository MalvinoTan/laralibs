<?php

namespace PsiMikroskil\Laralibs\Auth\Traits;

trait DeprecatedCanAuthorizeUser
{

    /**
     * Check if user has at least on of given permissions
     *
     * @param ...$permissions
     * @return bool
     * @deprecated Please use hasAnyPermissions instead
     */
    public function has_any_of_this_permission(...$permissions): bool
    {
        return $this->hasAnyPermissions(...$permissions);
    }

    /**
     * Check if user has at least on of given roles
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasAnyRoles instead
     */
    public function has_any_of_this_role(...$roles): bool
    {
        return $this->hasAnyRoles(...$roles);
    }

    /**
     * Get all user granted role
     *
     * @return array
     * @deprecated Please use getRoles instead
     */
    public function get_role(): array
    {
        return $this->getRoles();
    }

    /**
     * Get all user granted permission
     *
     * @return array
     * @deprecated Please use getPermissions instead
     */
    public function get_permission(): array
    {
        return $this->getPermissions();
    }

    /**
     * Alias for has_role() method
     *
     * @param mixed ...$roles
     * @return bool
     * @deprecated Please use hasRoles instead
     */
    public function is(...$roles): bool
    {
        return $this->hasRoles(...$roles);
    }

    /**
     * Check if user has all given role
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasRoles instead
     */
    public function has_role(...$roles): bool
    {
        return $this->hasRoles(...$roles);
    }

    /**
     * Alias for has_permission() method
     *
     * @param ...$permissions
     * @return bool
     * @deprecated Please use hasPermissions instead
     */
    public function can(...$permissions): bool
    {
        return $this->hasPermissions(...$permissions);
    }

    /**
     * Check if user has all given permissions
     *
     * @param mixed ...$permissions
     * @return bool
     * @deprecated Please use hasPermissions instead
     */
    public function has_permission(...$permissions): bool
    {
        return $this->hasPermissions(...$permissions);
    }

    /**
     * Check if user has at least on of given roles
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasAnyRoles instead
     */
    public function has_one_role(...$roles): bool
    {
        return $this->hasAnyRoles(...$roles);
    }

    /**
     * Get all user granted permission
     *
     * @return array
     * @deprecated Please use getPermissions instead
     */
    public function get_permissions(): array
    {
        return $this->getPermissions();
    }

    /**
     * Get all user granted role
     *
     * @return array
     * @deprecated Please use getRoles instead
     */
    public function get_roles(): array
    {
        return $this->getRoles();
    }
}
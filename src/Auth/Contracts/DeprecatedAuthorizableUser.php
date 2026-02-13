<?php

namespace PsiMikroskil\Laralibs\Auth\Contracts;

interface DeprecatedAuthorizableUser
{
    /**
     * Check if user has at least on of given permissions
     *
     * @param ...$permissions
     * @return bool
     * @deprecated Please use hasAnyPermissions instead
     */
    public function has_any_of_this_permission(...$permissions): bool;

    /**
     * Check if user has at least on of given roles
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasAnyRoles instead
     */
    public function has_any_of_this_role(...$roles): bool;

    /**
     * Get all user granted role
     *
     * @return array
     * @deprecated Please use getRoles instead
     */
    public function get_role(): array;

    /**
     * Get all user granted permission
     *
     * @return array
     * @deprecated Please use getPermissions instead
     */
    public function get_permission(): array;

    /**
     * Alias for has_role() method
     *
     * @param mixed ...$roles
     * @return bool
     * @deprecated Please use hasRoles instead
     */
    public function is(...$roles): bool;

    /**
     * Check if user has all given role
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasRoles instead
     */
    public function has_role(...$roles): bool;

    /**
     * Alias for has_permission() method
     *
     * @param ...$permissions
     * @return bool
     * @deprecated Please use hasPermissions instead
     */
    public function can(...$permissions): bool;

    /**
     * Check if user has all given permissions
     *
     * @param mixed ...$permissions
     * @return bool
     * @deprecated Please use hasPermissions instead
     */
    public function has_permission(...$permissions): bool;

    /**
     * Alias for has_any_of_this_role
     *
     * @param ...$roles
     * @return bool
     * @deprecated Please use hasAnyRoles instead
     */
    public function has_one_role(...$roles): bool;

    /**
     * Alias for get_permission()
     *
     * @return array
     * @deprecated Please use getPermissions instead
     */
    public function get_permissions(): array;

    /**
     * Alias for get_role()
     *
     * @return array
     * @deprecated Please use getRoles instead
     */
    public function get_roles(): array;
}
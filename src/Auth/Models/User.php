<?php

namespace PsiMikroskil\Laralibs\Auth\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use PsiMikroskil\Laralibs\Auth\Contracts\AuditableUser;
use PsiMikroskil\Laralibs\Auth\Contracts\AuthorizableUser;
use PsiMikroskil\Laralibs\Auth\Traits\CanAuditUser;
use PsiMikroskil\Laralibs\Auth\Traits\CanAuthenticateUser;
use PsiMikroskil\Laralibs\Auth\Traits\CanAuthorizeUser;

/**
 * @property int $id_user_account
 * @property int $id_individu
 * @property ?int $id_account_super_user
 * @property ?int $id_individu_super_user
 * @property int $client_id
 */
class User implements Authenticatable, AuthorizableUser, AuditableUser
{
    use CanAuthorizeUser, CanAuthenticateUser, CanAuditUser;

    protected array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    public function __get(string $key)
    {
        return $this->attributes[$key] ?? null;
    }

    public function __set(string $key, mixed $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }
}
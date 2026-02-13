<?php

namespace PsiMikroskil\Laralibs\Auth\UserProviders;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use PsiMikroskil\Laralibs\Auth\Models\User;
use PsiMikroskil\Laralibs\Database\Facades\Ldap;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\UserAccountRepository;
use PsiMikroskil\Laralibs\Database\Repositories\UserRoles\IndividuRepository;
use SensitiveParameter;

class LdapUserProvider implements UserProvider
{
    /**
     * Retrieve a user by their unique identifier.
     *
     * @param mixed $identifier
     * @return Authenticatable|null
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        $userdata = Ldap::search('uid=' . $identifier)->parse(0);
        return $this->createUserInstance($userdata, $identifier);
    }

    protected function createUserInstance(array $userdata, string $username): ?Authenticatable
    {
        $id_individu = (new IndividuRepository())->findUserIdByAkunMiso($username);
        $id_user_account = (new UserAccountRepository())->findAccountIdByUsernameMiso($username);

        if (!$id_individu || !$id_user_account) return null;


        return app()->make(User::class, [
            'username' => $username,
            'fullname' => $userdata['cn'][0],
            'email' => $userdata['mail'][0],
            'givenname' => $userdata['givenname'][0],
            'id_individu' => $id_individu,
            'id_user_account' => $id_user_account,
        ]);
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token.
     *
     * @param mixed $identifier
     * @param string $token
     * @return Authenticatable|null
     */
    public function retrieveByToken($identifier, #[SensitiveParameter] $token): ?Authenticatable
    {
        return null;
    }

    /**
     * Update the "remember me" token for the given user in storage.
     *
     * @param Authenticatable $user
     * @param string $token
     * @return void
     */
    public function updateRememberToken(Authenticatable $user, #[SensitiveParameter] $token): void
    {
        // nothing
    }

    /**
     * Retrieve a user by the given credentials.
     *
     * @param array $credentials
     * @return Authenticatable|null
     */
    public function retrieveByCredentials(#[SensitiveParameter] array $credentials): ?Authenticatable
    {
        if (!isset($credentials['username']) || !isset($credentials['password'])) {
            return null;
        }

        $username = $credentials['username'];
        $password = $credentials['password'];
        $user = null;

        $validated = config('app.env') == 'production'
            ? Ldap::bind($username, $password)
            : Ldap::userExist($username);

        if ($validated) {
            $userdata = Ldap::parse(0);
            $user = $this->createUserInstance($userdata, $username);
        }

        return $user;
    }

    /**
     * Validate a user against the given credentials.
     *
     * @param Authenticatable $user
     * @param array $credentials
     * @return bool
     */
    public function validateCredentials(Authenticatable $user, #[SensitiveParameter] array $credentials): bool
    {
        return true;
    }

    /**
     * Rehash the user's password if required and supported.
     *
     * @param Authenticatable $user
     * @param array $credentials
     * @param bool $force
     * @return void
     */
    public function rehashPasswordIfRequired(Authenticatable $user, #[SensitiveParameter] array $credentials, bool $force = false)
    {
        // nothing
    }
}
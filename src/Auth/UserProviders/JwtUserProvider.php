<?php

namespace PsiMikroskil\Laralibs\Auth\UserProviders;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Container\BindingResolutionException;
use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\UserAccountRepository;
use SensitiveParameter;
use Tymon\JWTAuth\JWTGuard;

class JwtUserProvider implements UserProvider
{
    /**
     * Retrieve a user by their unique identifier.
     *
     * @param mixed $identifier
     * @return Authenticatable|null
     * @throws BindingResolutionException
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard('jwt');
        $payload = $guard->payload();

        $token_client_id = $payload->get('aud');
        $id_user_account = $payload->get('sub');
        $id_individu = $payload->get('id_individu') ?? null;

        $id_account_super_user = $payload->get('act.sub') ?? null;
        $id_individu_super_user = $payload->get('act.id_individu') ?? null;

        if (!$id_user_account || !$id_individu || !$token_client_id) return null;

        if (config('authorizer.client_id') !== $token_client_id) {
            return null;
        }

        if (!(new UserAccountRepository())->validateIdUserAccountAndIdIndividu($id_user_account, $id_individu)) {
            return null;
        }

        return app()->make('laralibs.jwt.user.model', [
            'attributes' => [
                'client_id' => $token_client_id,
                'id_individu' => $id_individu,
                'id_account_super_user' => $id_account_super_user,
                'id_individu_super_user' => $id_individu_super_user,
                'id_user_account' => $id_user_account,
            ]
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
     * @return null
     */
    public function retrieveByCredentials(#[SensitiveParameter] array $credentials): null
    {
        return null;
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
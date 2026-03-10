<?php

namespace PsiMikroskil\Laralibs\Auth\UserProviders;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Container\BindingResolutionException;
use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Database\Repositories\Auth\UserAccountRepository;
use Tymon\JWTAuth\JWTGuard;

class MisoAccessTokenUserProvider extends EmptyUserProvider
{
    public function __construct(
        protected string $client_id,
        protected string $guard_name = 'miso_access_token',
        protected bool   $shouldValidateUser = false
    )
    {
    }

    /**
     * @throws BindingResolutionException
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard($this->guard_name);
        $payload = $guard->payload();

        $token_client_id = $payload->get('aud');
        $id_user_account = $payload->get('sub');
        $id_individu = $payload->get('id_individu') ?? null;

        $id_account_super_user = $payload->get('act.sub') ?? null;
        $id_individu_super_user = $payload->get('act.id_individu') ?? null;

        $scope = trim($payload->get('scope') ?? null);

        $token_client_id = $this->normalizeTokenClientId($token_client_id);

        if (!$id_user_account || !$id_individu || empty($token_client_id) || !in_array($this->client_id, $token_client_id) || !$scope || strlen($scope) == 0) return null;

        if ($this->shouldValidateUser) {
            if (!(new UserAccountRepository())->validateIdUserAccountAndIdIndividu($id_user_account, $id_individu)) {
                return null;
            }
        }

        return app()->make('miso_access_token_model', [
            'attributes' => [
                'id_individu' => $id_individu,
                'id_account_super_user' => $id_account_super_user,
                'id_individu_super_user' => $id_individu_super_user,
                'id_user_account' => $id_user_account,
                'scope' => $scope,
            ]
        ]);
    }

    protected function normalizeTokenClientId(string|null|array $token_client_id): array
    {
        if (!is_array($token_client_id)) {
            if (!$token_client_id) {
                return [];
            } else {
                $token_client_id = [$token_client_id];
            }
        }

        return explode(' ', $token_client_id[0]);
    }
}
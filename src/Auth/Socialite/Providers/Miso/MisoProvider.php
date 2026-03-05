<?php

namespace PsiMikroskil\Laralibs\Auth\Socialite\Providers\Miso;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Socialite\Two\User;
use SocialiteProviders\Manager\OAuth2\AbstractProvider;

class MisoProvider extends AbstractProvider
{
    /**
     * The scopes being requested.
     *
     * @var array
     */
    protected $scopes = ['openid', 'profile', 'email'];

    /**
     * Indicates if PKCE should be used.
     *
     * @var bool
     */
    protected $usesPKCE = true;

    /**
     * Determine if the provider is operating with state.
     *
     * @return bool
     */
    protected function usesState(): bool
    {
        return true;
    }

    /**
     * The separating character for the requested scopes.
     *
     * @var string
     */
    protected $scopeSeparator = ' ';

    /**
     * The cached user instance.
     *
     * @var MisoUser|null
     */
    protected $user;

    public function getMisoOpenIDConfigurationURI(): string
    {
        return config('services.miso.base_uri') . '/.well-known/openid-configuration';
    }

    /**
     * @throws GuzzleException
     */
    protected function getOpenIdConfiguration(): array
    {
        static $config;

        if ($config) {
            return $config;
        }

        $cache_store = $config('services.miso.cache.store');
        return Cache::store($cache_store)->rememberForever('miso-openid-configuration', function () {
            $response = $this->getHttpClient()->get($this->getMisoOpenIDConfigurationURI());

            return json_decode((string)$response->getBody(), true);
        });
    }

    /**
     * @throws GuzzleException
     */
    protected function getAuthUrl($state): string
    {
        $config = $this->getOpenIdConfiguration();

        return $this->buildAuthUrlFromBase(
            $config['authorization_endpoint'],
            $state
        );
    }

    /**
     * Get the GET parameters for the code request.
     *
     * @param string|null $state
     * @return array
     */
    protected function getCodeFields($state = null): array
    {
        $this->request->session()->put('nonce', Str::random());
        $nonce = $this->request->session()->get('nonce');

        $fields = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUrl,
            'scope' => $this->formatScopes($this->getScopes(), $this->scopeSeparator),
            'response_type' => 'code',
            'nonce' => $nonce,
            'state' => $state,
            'code_challenge' => $this->getCodeChallenge(),
            'code_challenge_method' => $this->getCodeChallengeMethod()
        ];

        return array_merge($fields, $this->parameters);
    }

    /**
     * @throws GuzzleException
     */
    protected function getTokenUrl()
    {
        $config = $this->getOpenIdConfiguration();

        return $config['token_endpoint'];
    }

    /**
     * @throws GuzzleException
     */
    protected function getUserByToken($token)
    {
        $config = $this->getOpenIdConfiguration();

        $response = $this->getHttpClient()->get(
            $config['userinfo_endpoint'],
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]
        );

        return json_decode((string)$response->getBody(), true);
    }

    protected function mapUserToObject(array $user): User
    {
        return (new MisoUser())
            ->setRaw($user)
            ->map([
                'id' => $user['sub'] ?? null,
                'name' => $user['name'] ?? null,
                'email' => $user['email'] ?? null,
            ]);
    }

    /**
     * Create a user instance from the given data.
     *
     * @param array $response
     * @param array $user
     * @return User
     */
    protected function userInstance(array $response, array $user): User
    {
        $this->user = $this->mapUserToObject($user);

        return $this->user->setToken(Arr::get($response, 'access_token'))
            ->setRefreshToken(Arr::get($response, 'refresh_token'))
            ->setExpiresIn(Arr::get($response, 'expires_in'))
            ->setSessionToken(Arr::get($response, 'session_token'))
            ->setApprovedScopes(explode($this->scopeSeparator, Arr::get($response, 'scope', '')));
    }
}
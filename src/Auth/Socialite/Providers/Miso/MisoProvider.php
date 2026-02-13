<?php

namespace PsiMikroskil\Laralibs\Auth\Socialite\Providers\Miso;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\User;

class MisoProvider extends AbstractProvider
{
    /**
     * The scopes being requested.
     *
     * @var array
     */
    protected $scopes = ['openid', 'profile', 'email'];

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

        $response = $this->getHttpClient()->get($this->getMisoOpenIDConfigurationURI());

        return $config = json_decode((string)$response->getBody(), true);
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
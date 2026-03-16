<?php

namespace PsiMikroskil\Laralibs\Authorizer\Drivers;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use PsiMikroskil\Laralibs\Authorizer\Contracts\AuthorizerDriver;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerServerConfigurationData;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserAccountData;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserRbacData;
use PsiMikroskil\Laralibs\Authorizer\Exceptions\AuthorizerFetchException;
use PsiMikroskil\Laralibs\Authorizer\Exceptions\InvalidCredentialProviderException;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithCache;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithInMemoryStorage;
use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class RemoteDriver extends AuthorizerDriver
{
    use InteractsWithCache, InteractsWithInMemoryStorage;

    public function __construct(protected array $driver_configuration = [])
    {
    }

    public function clearCache(?string $user_id = null, ?string $client_id = null): void
    {
        $this->getInMemoryStorageInstance()->flush();

        parent::clearCache($user_id, $client_id);
    }

    /**
     * @throws \Exception
     */
    public function getUserAccountData(string $user_id): ?AuthorizerUserAccountData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isMemoryStorageEnabled() && $this->getInMemoryStorageInstance()->accountDataStored($user_id)) {
            $results = $this->getInMemoryStorageInstance()->getUserAccountData($user_id);
        } else {
            if ($enable_cache) {
                $results = $this->rememberUserAccountData($user_id, fn() => $this->fetchUserAccountData($user_id));
            } else {
                $results = $this->fetchUserAccountData($user_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->getInMemoryStorageInstance()->storeAccountData($user_id, $results);
            }
        }

        if (!is_array($results)) {
            return null;
        }

        return AuthorizerUserAccountData::fromArray($results);
    }

    protected function fetchUserAccountData(string $user_id): array
    {
        $uri = $this->getAuthorizerServerConfiguration()->getUserAccountDataURI();

        try {
            $response = Http::withToken($this->getCredentialToken())->acceptJson()->get($uri, [
                'user_id' => $user_id,
            ]);

            if ($response->failed()) {
                throw new AuthorizerFetchException();
            }

            return [
                'id_user_account' => $response->json('data.id_user_account'),
                'id_individu' => $response->json('data.id_individu'),
                'username_miso' => $response->json('data.username_miso'),
                'email_outlook' => $response->json('data.email_outlook'),
            ];
        } catch (Throwable $exception) {
            throw new AuthorizerFetchException($exception->getMessage() ?? null);
        }
    }

    protected function getAuthorizerServerConfiguration(): AuthorizerServerConfigurationData
    {
        $uri = $this->driver_configuration['authorizer_server_discovery_uri'];

        try {
            $response = Http::withToken($this->getCredentialToken())->acceptJson()->get($uri);

            if ($response->failed()) {
                throw new AuthorizerFetchException();
            }

            return new AuthorizerServerConfigurationData(
                $response->json('data.user_rbac_uri'),
                $response->json('data.user_account_uri')
            );
        } catch (Throwable $exception) {
            throw new AuthorizerFetchException($exception->getMessage() ?? null);
        }
    }

    /**
     * @throws BindingResolutionException
     */
    protected function getCredentialToken(): string
    {
        $provider = $this->driver_configuration['credential_provider'] ?? null;

        if (!$provider) {
            throw new InvalidCredentialProviderException('Credential provider not configured.');
        }

        if (is_callable($provider)) {
            return $provider();
        }

        // Class + method array
        if (is_array($provider) && count($provider) === 2) {
            [$class, $method] = $provider;

            if (is_string($class) && class_exists($class)) {
                $instance = app()->make($class);
            } elseif (is_object($class)) {
                $instance = $class;
            } else {
                throw new InvalidCredentialProviderException('Invalid credential provider class.');
            }

            if (!method_exists($instance, $method)) {
                throw new InvalidCredentialProviderException("Method $method does not exist on provider.");
            }

            return $instance->{$method}();
        }

        // Instance object with __invoke
        if (is_object($provider) && method_exists($provider, '__invoke')) {
            return $provider();
        }

        Request::bearerToken();

        throw new InvalidCredentialProviderException('Invalid credential provider type.');
    }

    /**
     * @throws Exception
     */
    public function getUserRbacData(string $user_id, string $client_id): AuthorizerUserRbacData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isMemoryStorageEnabled() && $this->getInMemoryStorageInstance()->rbacDataStored($user_id, $client_id)) {
            $results = $this->getInMemoryStorageInstance()->getUserRbacData($user_id, $client_id);
        } else {
            if ($enable_cache) {
                $results = $this->rememberUserRbacData($user_id, $client_id, fn() => $this->fetchUserRbacData($user_id, $client_id));
            } else {
                $results = $this->fetchUserRbacData($user_id, $client_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->getInMemoryStorageInstance()->storeRbacData($user_id, $client_id, $results);
            }
        }

        return AuthorizerUserRbacData::fromArray($results);
    }

    protected function fetchUserRbacData(string $user_id, string $client_id): array
    {
        $uri = $this->getAuthorizerServerConfiguration()->getUserRbacDataURI();

        try {
            $response = Http::withToken($this->getCredentialToken())->acceptJson()->get($uri, [
                'client_id' => $client_id,
                'user_id' => $user_id,
            ]);

            if ($response->failed()) {
                throw new AuthorizerFetchException();
            }

            return [
                'roles' => $response->json('data.roles'),
                'permissions' => $response->json('data.permissions'),
            ];
        } catch (Throwable $exception) {
            throw new AuthorizerFetchException($exception->getMessage() ?? null);
        }
    }
}
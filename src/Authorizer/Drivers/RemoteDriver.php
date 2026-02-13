<?php

namespace PsiMikroskil\Laralibs\Authorizer\Drivers;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use PsiMikroskil\Laralibs\Authorizer\Contracts\AuthorizerDriver;
use PsiMikroskil\Laralibs\Authorizer\DataTransferObjects\AuthorizerUserData;
use PsiMikroskil\Laralibs\Authorizer\Exceptions\AuthorizerFetchException;
use PsiMikroskil\Laralibs\Authorizer\Exceptions\InvalidCredentialProviderException;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithCache;
use PsiMikroskil\Laralibs\Authorizer\Traits\InteractsWithInMemoryStorage;
use Throwable;

class RemoteDriver extends AuthorizerDriver
{
    use InteractsWithCache, InteractsWithInMemoryStorage;

    public function __construct(protected array $driver_configuration = [])
    {
    }


    public function getUserData(string $user_id, string $client_id): AuthorizerUserData
    {
        $enable_cache = config('authorizer.cache.enabled');

        if ($this->isUserDataStoredOnMemory($user_id, $client_id)) {
            $results = $this->getUserDataFromMemoryStorage($user_id, $client_id);
        } else {
            if ($enable_cache) {
                $results = $this->remember($user_id, $client_id, fn() => $this->fetchFromURI($user_id, $client_id));
            } else {
                $results = $this->fetchFromURI($user_id, $client_id);
            }

            if ($this->isMemoryStorageEnabled()) {
                $this->storeUserDataOnMemoryStorage($user_id, $client_id, $results);
            }
        }

        return new AuthorizerUserData(
            $results['roles'],
            $results['permissions'],
        );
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
                throw new InvalidCredentialProviderException("Method {$method} does not exist on provider.");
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

    protected function fetchFromURI(string $user_id, string $client_id): array
    {
        $uri = $this->driver_configuration['uri'];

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

    /**
     * @inheritDoc
     */
    public function clearCache(?string $user_id = null, ?string $client_id = null): void
    {
        $this->flushMemoryStorage();

        parent::clearCache($user_id, $client_id);
    }
}
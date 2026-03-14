<?php

namespace PsiMikroskil\Laralibs\Authorizer\Traits;

use Closure;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

trait InteractsWithCache
{
    public function supportsCache(): bool
    {
        return true;
    }

    protected function rememberUserRbacData(string $user_id, string $client_id, Closure $closure): array
    {
        return $this->getCacheInstance()
            ->tags($this->resolveCacheTags())
            ->remember(
                $this->resolveUserRbacCacheKey($user_id, $client_id),
                $this->resolveCacheTtl(),
                $closure
            );
    }

    protected function getCacheInstance(): Repository
    {
        return Cache::driver(config('authorizer.cache.driver'));
    }

    protected function resolveCacheTags(): array
    {
        return config('authorizer.cache.tags', ['authorizer']);
    }

    protected function resolveUserRbacCacheKey(string $user_id, string $client_id): string
    {
        return "authorizer:user:$user_id::rbac:$client_id";
    }

    protected function resolveCacheTtl(): int
    {
        return config('authorizer.cache.ttl', 604800);
    }

    protected function rememberUserAccountData(string $user_id, Closure $closure): array
    {
        return $this->getCacheInstance()
            ->tags($this->resolveCacheTags())
            ->remember(
                $this->resolveUserAccountCacheKey($user_id),
                $this->resolveCacheTtl(),
                $closure
            );
    }

    protected function resolveUserAccountCacheKey(string $user_id): string
    {
        return "authorizer:user:$user_id:account";
    }

    protected function forget(?string $user_id = null, ?string $client_id = null): void
    {
        if (!$client_id) $client_id = $this->resolveDefaultClientId();

        if ($client_id && $user_id) {
            $this->getCacheInstance()->forget($this->resolveUserRbacCacheKey($user_id, $client_id));
            $this->getCacheInstance()->forget($this->resolveUserAccountCacheKey($user_id));
        } else {
            $this->getCacheInstance()->tags($this->resolveCacheTags())->flush();
        }
    }
}
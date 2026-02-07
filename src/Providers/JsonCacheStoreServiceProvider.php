<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Cache\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Cache\Stores\JsonCacheStore;

class JsonCacheStoreServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        $driver_name = env('LARALIBS_JSON_CACHE_STORE_NAME', 'laralibs_json_cache');

        Cache::extend($driver_name, function (Application $app, array $config) {
            $path = $config['path'];
            $prefix = $config['prefix'] ?? null;
            $filesystem = $app->make(Filesystem::class);
            $store = new JsonCacheStore($filesystem, $path, $prefix);

            return new Repository($store);
        });
    }
}


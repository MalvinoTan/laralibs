<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Authorizer\AuthorizerManager;
use PsiMikroskil\Laralibs\Authorizer\Facades\Authorizer;

class AuthorizerServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/authorizer.php', 'authorizer'
        );

        $this->app->alias(AuthorizerManager::class, 'authorizer');

        $this->app->singleton('authorizer', function ($app) {
            return new AuthorizerManager($app);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/authorizer.php' => config_path('authorizer.php'),
            ], 'laralibs-authorizer-config');
        }
    }

    public function provides(): array
    {
        return [
            Authorizer::class,
            AuthorizerManager::class,
            'authorizer'
        ];
    }
}
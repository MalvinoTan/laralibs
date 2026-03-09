<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Auth\UserProviders\MisoAccessTokenUserProvider;

class MisoServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/services.php', 'services'
        );

        $user_model = config('auth.providers.miso_access_token.model');
        $this->app->bind('miso_access_token_model', $user_model);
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
                __DIR__ . '/../../config/services.php' => config_path('services.php'),
            ], 'laralibs-config-services');
        }

        Auth::provider('miso_access_token', function () {
            return new MisoAccessTokenUserProvider(
                config('services.miso.client_id', config('authorizer.client_id'))
            );
        });
    }
}
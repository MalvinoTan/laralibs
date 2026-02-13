<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Auth\UserProviders\JwtUserProvider;

class JwtServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/auth.php', 'auth'
        );

        $user_model = config('auth.providers.jwt.model');
        $this->app->bind('laralibs.jwt.user.model', $user_model);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        Auth::provider('jwt', function () {
            return new JwtUserProvider();
        });
    }
}
<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Support\ServiceProvider;

class LaralibsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/laralibs.php', 'laralibs'
        );
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/repository.php', 'repository'
        );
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
                __DIR__ . '/../../config/laralibs.php' => config_path('laralibs.php'),
            ], 'laralibs-config-main');
            $this->publishes([
                __DIR__ . '/../../config/repository.php' => config_path('repository.php'),
            ], 'laralibs-config-repository');

            $this->publishes([
                __DIR__ . '/../resources/lang' => resource_path('lang'),
            ], 'laralibs-lang-responses');
        }
    }
}
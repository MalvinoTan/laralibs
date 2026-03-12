<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Console\Commands\Generator\CreateEnforcerCommand;
use PsiMikroskil\Laralibs\Console\Commands\Generator\CreateModelCommand;
use PsiMikroskil\Laralibs\Console\Commands\Generator\CreateRepositoryCommand;
use PsiMikroskil\Laralibs\Console\Commands\Generator\CreateRequestCommand;
use PsiMikroskil\Laralibs\Console\Commands\Generator\CreateServiceCommand;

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
                __DIR__ . '/../../resources/lang' => resource_path('lang'),
            ], 'laralibs-lang-responses');

            $this->commands([
                CreateRepositoryCommand::class,
                CreateModelCommand::class,
                CreateEnforcerCommand::class,
                CreateRequestCommand::class,
                CreateServiceCommand::class
            ]);
        }
    }
}
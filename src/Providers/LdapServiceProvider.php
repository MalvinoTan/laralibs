<?php

namespace PsiMikroskil\Laralibs\Providers;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use PsiMikroskil\Laralibs\Database\Ldap;

class LdapServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/ldap.php', 'ldap'
        );

        $this->app->bind(Ldap::class, function () {
            return new Ldap(
                config('ldap.hostname'),
                config('ldap.port'),
                config('ldap.default_dn'),
                config('ldap.version')
            );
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
                __DIR__ . '/../../config/ldap.php' => config_path('ldap.php'),
            ], 'laralibs-config-ldap');
        }
    }

    public function provides(): array
    {
        return [Ldap::class];
    }
}
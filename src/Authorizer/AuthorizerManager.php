<?php

namespace PsiMikroskil\Laralibs\Authorizer;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Manager;
use PsiMikroskil\Laralibs\Authorizer\Drivers\DatabaseDriver;
use PsiMikroskil\Laralibs\Authorizer\Drivers\RemoteDriver;

/**
 * Authorizer
 * Authorization Library With RBAC and Inheritance Functionality
 *
 * @version 2.0
 */
class AuthorizerManager extends Manager
{
    public function getDefaultDriver()
    {
        return $this->config->get('authorizer.default');
    }

    /**
     * @throws BindingResolutionException
     */
    public function createDatabaseDriver(): DatabaseDriver
    {
        return $this->container->make(DatabaseDriver::class, [
            'driver_configuration' => $this->config->get('authorizer.drivers.database', [])
        ]);
    }

    /**
     * @throws BindingResolutionException
     */
    public function createRemoteDriver(): RemoteDriver
    {
        return $this->container->make(RemoteDriver::class, [
            'driver_configuration' => $this->config->get('authorizer.drivers.remote', [])
        ]);
    }
}
<?php

namespace PsiMikroskil\Laralibs\Authorizer;

use Illuminate\Support\Manager;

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
}
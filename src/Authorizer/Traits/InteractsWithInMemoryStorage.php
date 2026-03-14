<?php

namespace PsiMikroskil\Laralibs\Authorizer\Traits;

use PsiMikroskil\Laralibs\Authorizer\AuthorizerStorage;

trait InteractsWithInMemoryStorage
{
    protected AuthorizerStorage $in_memory_storage;

    protected function getInMemoryStorageInstance(): AuthorizerStorage
    {
        if (!isset($this->in_memory_storage)) {
            $this->in_memory_storage = new AuthorizerStorage($this->driver_configuration['memory_storage']['size'] ?? 100);
        }
        
        return $this->in_memory_storage;
    }

    protected function isMemoryStorageEnabled(): bool
    {
        return $this->driver_configuration['memory_storage']['enabled'] ?? true;
    }
}
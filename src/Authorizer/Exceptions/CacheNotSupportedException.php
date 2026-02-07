<?php

namespace PsiMikroskil\Laralibs\Authorizer\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class CacheNotSupportedException extends Exception
{
    public function __construct(
        string     $message = "This authorizer driver doesn't support caching",
        int        $code = 0,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
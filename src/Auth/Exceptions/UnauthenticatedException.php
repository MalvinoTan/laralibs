<?php

namespace PsiMikroskil\Laralibs\Auth\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class UnauthenticatedException extends Exception
{
    public function __construct(
        string     $message = "Unauthenticated. Please login first",
        int        $code = 401,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
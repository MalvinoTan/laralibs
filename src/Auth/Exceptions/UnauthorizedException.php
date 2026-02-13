<?php

namespace PsiMikroskil\Laralibs\Auth\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class UnauthorizedException extends Exception
{
    public function __construct(
        string     $message = "You don't have the permissions to do this.",
        int        $code = 403,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
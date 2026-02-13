<?php

namespace PsiMikroskil\Laralibs\Http\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class InvalidEnforcerException extends Exception
{
    public function __construct(
        string     $message = "Invalid Enforcer ! Enforcer class must implement EnforcerInterface.",
        int        $code = 500,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
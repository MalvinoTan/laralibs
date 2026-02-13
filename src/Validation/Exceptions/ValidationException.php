<?php

namespace PsiMikroskil\Laralibs\Validation\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class ValidationException extends Exception
{
    public function __construct(string $message = "Invalid parameter", int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
<?php

namespace PsiMikroskil\Laralibs\Authorizer\Exceptions;

use PsiMikroskil\Laralibs\Exception\Contracts\JsonRenderableException;
use RuntimeException;
use Throwable;

class InvalidCredentialProviderException extends RuntimeException implements JsonRenderableException
{
    public function __construct(
        string     $message = "Invalid credentials provider.",
        int        $code = 500,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
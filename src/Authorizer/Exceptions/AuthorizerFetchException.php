<?php

namespace PsiMikroskil\Laralibs\Authorizer\Exceptions;

use PsiMikroskil\Laralibs\Exception\Contracts\JsonRenderableException;
use RuntimeException;
use Throwable;

class AuthorizerFetchException extends RuntimeException implements JsonRenderableException
{
    public function __construct(
        string     $message = "Failed to fetch user data from remote server.",
        int        $code = 500,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
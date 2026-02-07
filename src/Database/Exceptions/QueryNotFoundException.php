<?php

namespace PsiMikroskil\Laralibs\Database\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class QueryNotFoundException extends Exception
{
    public function __construct(
        string     $message = "Data with given query is not found",
        int        $code = 404,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
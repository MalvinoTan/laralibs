<?php

namespace PsiMikroskil\Laralibs\Database\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class EmptyWhereClauseException extends Exception
{
    public function __construct(
        string     $message = "Empty where clause in current executed query !",
        int        $code = 500,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}
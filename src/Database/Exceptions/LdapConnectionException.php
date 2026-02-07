<?php

namespace PsiMikroskil\Laralibs\Database\Exceptions;

use PsiMikroskil\Laralibs\Exception\Exception;
use Throwable;

class LdapConnectionException extends Exception
{
    public function __construct(string $message = "LDAP Connection Failed", int $code = 500, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
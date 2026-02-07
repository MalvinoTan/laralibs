<?php

namespace PsiMikroskil\Laralibs\Cache\Exceptions;

use InvalidArgumentException as BaseInvalidArgumentException;
use Psr\SimpleCache\InvalidArgumentException;

class InvalidCacheKeyException extends BaseInvalidArgumentException implements InvalidArgumentException
{

}
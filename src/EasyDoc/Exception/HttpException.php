<?php

namespace EasyDoc\Exception;

use RuntimeException;
use Throwable;

class HttpException extends RuntimeException
{
    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct("HTTP error: $message", $code, $previous);
    }
}

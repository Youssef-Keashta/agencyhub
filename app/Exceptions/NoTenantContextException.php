<?php

namespace App\Exceptions;
use RuntimeException;

class NoTenantContextException extends RuntimeException
{
    public function __construct($message = "No tenant context found.", $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public static function forQuery(string $model): self
    {
        return new self("Attempted to query {$model} without an active tenant context.");
    }
}
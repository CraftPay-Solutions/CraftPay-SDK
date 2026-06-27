<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Exceptions;

use RuntimeException;

class CraftPayException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $errorCode = 'unknown',
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}

<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Exceptions;

class GatewayUnavailableException extends CraftPayException
{
    public function __construct(string $message = 'Wybrana bramka płatności jest niedostępna.')
    {
        parent::__construct($message, 'gateway_unavailable', 422);
    }
}

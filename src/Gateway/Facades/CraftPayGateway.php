<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Facades;

use CraftPay\Sdk\Gateway\Models\CraftPayOrder;
use CraftPay\Sdk\Gateway\Support\GatewayManager;
use Illuminate\Support\Facades\Facade;

class CraftPayGateway extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GatewayManager::class;
    }
}

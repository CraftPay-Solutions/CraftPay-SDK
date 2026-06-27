<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Facades;

use CraftPay\Sdk\Client\CraftPayClient;
use CraftPay\Sdk\Client\Resources\CategoryResource;
use CraftPay\Sdk\Client\Resources\OrderResource;
use CraftPay\Sdk\Client\Resources\PackageResource;
use CraftPay\Sdk\Client\Resources\ShopResource;
use CraftPay\Sdk\Client\Resources\VoucherResource;
use Illuminate\Support\Facades\Facade;

class CraftPay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CraftPayClient::class;
    }
}

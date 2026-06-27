<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Exceptions;

class ShopNotFoundException extends CraftPayException
{
    public function __construct(string $uuid)
    {
        parent::__construct("Sklep '{$uuid}' nie istnieje lub jest wyłączony.", 'shop_not_found', 404);
    }
}

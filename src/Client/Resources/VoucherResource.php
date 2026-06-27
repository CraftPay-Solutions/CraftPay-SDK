<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Resources;

use CraftPay\Sdk\Client\CraftPayClient;

class VoucherResource
{
    public function __construct(private CraftPayClient $client) {}

    

    public function validate(array $data): array
    {
        return $this->client->post("shops/{$this->client->shopUuid}/vouchers/validate", $data);
    }
}

<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Resources;

use CraftPay\Sdk\Client\CraftPayClient;

class PackageResource
{
    public function __construct(private CraftPayClient $client) {}

    
    public function all(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/packages")['data'];
    }
}

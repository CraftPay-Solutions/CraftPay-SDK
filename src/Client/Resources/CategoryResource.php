<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Resources;

use CraftPay\Sdk\Client\CraftPayClient;

class CategoryResource
{
    public function __construct(private CraftPayClient $client) {}

    
    public function all(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/categories")['data'];
    }

    
    public function packages(int|string $categoryId): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/categories/{$categoryId}/packages")['data'];
    }
}

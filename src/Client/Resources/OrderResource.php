<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Resources;

use CraftPay\Sdk\Client\CraftPayClient;
use CraftPay\Sdk\Client\Exceptions\GatewayUnavailableException;

class OrderResource
{
    public function __construct(private CraftPayClient $client) {}

    

    public function create(array $data): array
    {
        return $this->client->post("shops/{$this->client->shopUuid}/orders", $data)['data'];
    }

    
    public function status(string $token): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/orders/{$token}")['data'];
    }

    

    public function transactions(array $filters = []): array
    {
        return $this->client->getAuthenticated("shops/{$this->client->shopUuid}/transactions", $filters);
    }
}

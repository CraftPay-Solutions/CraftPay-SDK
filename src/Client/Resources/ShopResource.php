<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client\Resources;

use CraftPay\Sdk\Client\CraftPayClient;

class ShopResource
{
    public function __construct(private CraftPayClient $client) {}

    
    public function get(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}")['data'];
    }

    
    public function gateways(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/gateways")['data'];
    }

    
    public function topPlayers(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/top-players")['data'];
    }

    
    public function recentPurchases(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/recent-purchases")['data'];
    }

    
    public function announcements(): array
    {
        return $this->client->get("shops/{$this->client->shopUuid}/announcements")['data'];
    }

    

    public function me(): array
    {
        return $this->client->getAuthenticated("shops/{$this->client->shopUuid}/me")['data'];
    }
}

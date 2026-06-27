<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Client;

use CraftPay\Sdk\Client\Exceptions\CraftPayException;
use CraftPay\Sdk\Client\Exceptions\ShopNotFoundException;
use CraftPay\Sdk\Client\Resources\CategoryResource;
use CraftPay\Sdk\Client\Resources\OrderResource;
use CraftPay\Sdk\Client\Resources\PackageResource;
use CraftPay\Sdk\Client\Resources\ShopResource;
use CraftPay\Sdk\Client\Resources\VoucherResource;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class CraftPayClient
{
    public function __construct(
        public readonly string $baseUrl,
        public readonly string $shopUuid,
        private readonly string $apiSecret = '',
        private readonly int $timeout = 15,
    ) {}

    

    public function shop(): ShopResource
    {
        return new ShopResource($this);
    }

    public function categories(): CategoryResource
    {
        return new CategoryResource($this);
    }

    public function packages(): PackageResource
    {
        return new PackageResource($this);
    }

    public function orders(): OrderResource
    {
        return new OrderResource($this);
    }

    public function vouchers(): VoucherResource
    {
        return new VoucherResource($this);
    }

    

    public function get(string $path, array $query = []): array
    {
        $response = $this->http()->get($this->url($path), $query);
        return $this->handle($response, $path);
    }

    public function post(string $path, array $data = []): array
    {
        $response = $this->http()->post($this->url($path), $data);
        return $this->handle($response, $path);
    }

    public function getAuthenticated(string $path, array $query = []): array
    {
        $response = $this->httpAuth()->get($this->url($path), $query);
        return $this->handle($response, $path);
    }

    

    private function http(): PendingRequest
    {
        return Http::timeout($this->timeout)
            ->acceptJson()
            ->withHeaders(['User-Agent' => 'CraftPay-SDK/1.0']);
    }

    private function httpAuth(): PendingRequest
    {
        return $this->http()->withToken($this->apiSecret);
    }

    private function url(string $path): string
    {
        return "{$this->baseUrl}/v1/{$path}";
    }

    private function handle(\Illuminate\Http\Client\Response $response, string $path): array
    {
        $body = $response->json() ?? [];

        if ($response->status() === 404) {
            throw new ShopNotFoundException($this->shopUuid);
        }

        if (!$response->successful()) {
            $errorCode = $body['error'] ?? 'api_error';
            $message   = $body['message'] ?? "CraftPay API error {$response->status()} na {$path}";
            throw new CraftPayException($message, $errorCode, $response->status());
        }

        return $body;
    }
}

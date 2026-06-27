<?php

declare(strict_types=1);

namespace CraftPay\Sdk;

use CraftPay\Sdk\Client\CraftPayClient;
use CraftPay\Sdk\Gateway\Contracts\PaymentDriverInterface;
use CraftPay\Sdk\Gateway\Support\GatewayManager;
use CraftPay\Sdk\Gateway\Support\WebhookDispatcher;
use Illuminate\Support\ServiceProvider;

class CraftPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/craftpay.php', 'craftpay');

        $this->app->singleton(CraftPayClient::class, function ($app) {
            $cfg = $app['config']['craftpay.client'];
            return new CraftPayClient(
                baseUrl:   rtrim($cfg['base_url'], '/'),
                shopUuid:  $cfg['shop_uuid'],
                apiSecret: $cfg['api_secret'],
                timeout:   $cfg['timeout'],
            );
        });

        $this->app->singleton(WebhookDispatcher::class);
        $this->app->singleton(GatewayManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/craftpay.php' => config_path('craftpay.php'),
            ], 'craftpay-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'craftpay-migrations');
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if (config('craftpay.gateway.enabled')) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/craftpay.php');
        }
    }
}

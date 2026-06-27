<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Support;

use CraftPay\Sdk\Gateway\Models\CraftPayOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookDispatcher
{
    public function dispatch(CraftPayOrder $order, string $status = 'paid'): void
    {
        $apiKey    = config('craftpay.gateway.api_key');
        $header    = config('craftpay.gateway.webhook_header', 'X-CraftPay-Signature');
        $channel   = config('craftpay.gateway.log_channel', 'stack');
        $paidAt    = now()->toISOString();

        $signature = SignatureHelper::forWebhook(
            $apiKey,
            $order->payment_id,
            $order->order_id,
            $order->amount,
            $status,
        );

        $payload = [
            'payment_id' => $order->payment_id,
            'order_id'   => $order->order_id,
            'amount'     => $order->amount,
            'currency'   => $order->currency,
            'status'     => $status,
            'paid_at'    => $paidAt,
        ];

        try {
            $response = Http::timeout((int) config('craftpay.client.timeout', 15))
                ->withHeaders([$header => $signature])
                ->post($order->notify_url, $payload);

            Log::channel($channel)->info('CraftPay webhook dispatched', [
                'order_id'   => $order->order_id,
                'status'     => $status,
                'http_status' => $response->status(),
            ]);

            if (!$response->successful()) {
                throw new \RuntimeException("CraftPay webhook zwrócił HTTP {$response->status()}");
            }
        } catch (\Exception $e) {
            Log::channel($channel)->error('CraftPay webhook failed', [
                'order_id' => $order->order_id,
                'error'    => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}

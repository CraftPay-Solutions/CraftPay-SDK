<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Support;

use CraftPay\Sdk\Gateway\Models\CraftPayOrder;

class GatewayManager
{
    public function __construct(private WebhookDispatcher $dispatcher) {}

    

    public function notifyPaid(string $orderId, string $paymentId, ?string $amount = null): void
    {
        $order = $this->findOrFail($orderId);

        $order->payment_id = $paymentId;
        $order->status     = 'paid';
        $order->paid_at    = now();

        if ($amount !== null) {
            $order->amount = $amount;
        }

        $order->save();

        $this->dispatcher->dispatch($order, 'paid');
    }

    

    public function notifyFailed(string $orderId): void
    {
        $order = $this->findOrFail($orderId);

        $order->status = 'failed';
        $order->save();

        $this->dispatcher->dispatch($order, 'failed');
    }

    public function findOrder(string $orderId): ?CraftPayOrder
    {
        return CraftPayOrder::where('order_id', $orderId)->first();
    }

    private function findOrFail(string $orderId): CraftPayOrder
    {
        return CraftPayOrder::where('order_id', $orderId)->firstOrFail();
    }
}

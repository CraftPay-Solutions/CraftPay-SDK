<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Support;

final class SignatureHelper
{
    

    public static function forCreateRequest(
        string $apiKey,
        string $orderId,
        string $amount,
        string $notifyUrl,
    ): string {
        return hash_hmac('sha256', "{$orderId}|{$amount}|{$notifyUrl}", $apiKey);
    }

    

    public static function forWebhook(
        string $apiKey,
        string $paymentId,
        string $orderId,
        string $amount,
        string $status,
    ): string {
        return hash_hmac('sha256', "{$paymentId}|{$orderId}|{$amount}|{$status}", $apiKey);
    }

    public static function verify(string $expected, string $received): bool
    {
        return hash_equals($expected, $received);
    }
}

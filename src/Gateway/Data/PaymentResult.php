<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Data;

final readonly class PaymentResult
{
    public function __construct(
        public string $paymentId,
        public string $paymentUrl,
    ) {}
}

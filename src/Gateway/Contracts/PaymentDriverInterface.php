<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Contracts;

use CraftPay\Sdk\Gateway\Data\CreatePaymentRequest;
use CraftPay\Sdk\Gateway\Data\PaymentResult;

interface PaymentDriverInterface
{
    

    public function createPayment(CreatePaymentRequest $request): PaymentResult;
}

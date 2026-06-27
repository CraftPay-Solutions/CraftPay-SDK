<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Data;

use Illuminate\Http\Request;

final readonly class CreatePaymentRequest
{
    public function __construct(
        public string $orderId,
        public string $amount,
        public string $currency,
        public string $description,
        public string $returnUrl,
        public string $notifyUrl,
        public string $signature,
        public string $apiKey,
    ) {}

    public static function fromHttpRequest(Request $request, string $apiKey): self
    {
        return new self(
            orderId:     (string) $request->input('order_id', ''),
            amount:      (string) $request->input('amount', ''),
            currency:    (string) $request->input('currency', 'PLN'),
            description: (string) $request->input('description', ''),
            returnUrl:   (string) $request->input('return_url', ''),
            notifyUrl:   (string) $request->input('notify_url', ''),
            signature:   (string) $request->input('signature', ''),
            apiKey:      $apiKey,
        );
    }
}

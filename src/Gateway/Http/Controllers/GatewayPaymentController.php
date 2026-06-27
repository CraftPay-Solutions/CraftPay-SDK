<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Http\Controllers;

use CraftPay\Sdk\Gateway\Contracts\PaymentDriverInterface;
use CraftPay\Sdk\Gateway\Data\CreatePaymentRequest;
use CraftPay\Sdk\Gateway\Models\CraftPayOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class GatewayPaymentController extends Controller
{
    public function __construct(private PaymentDriverInterface $driver) {}

    

    public function create(Request $request): JsonResponse
    {
        $apiKey = (string) $request->attributes->get('craftpay_api_key');
        $dto    = CreatePaymentRequest::fromHttpRequest($request, $apiKey);
        $channel = config('craftpay.gateway.log_channel', 'stack');

        Log::channel($channel)->info('CraftPay payment create', [
            'order_id' => $dto->orderId,
            'amount'   => $dto->amount,
        ]);

        try {
            $result = $this->driver->createPayment($dto);
        } catch (\RuntimeException $e) {
            Log::channel($channel)->error('CraftPay driver error', [
                'order_id' => $dto->orderId,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'payment_failed',
                'message' => $e->getMessage(),
            ], 502);
        }

        CraftPayOrder::create([
            'order_id'    => $dto->orderId,
            'payment_id'  => $result->paymentId,
            'amount'      => $dto->amount,
            'currency'    => $dto->currency,
            'status'      => 'pending',
            'notify_url'  => $dto->notifyUrl,
            'return_url'  => $dto->returnUrl,
            'description' => $dto->description,
            'driver'      => config('craftpay.gateway.driver'),
        ]);

        return response()->json([
            'payment_id'  => $result->paymentId,
            'payment_url' => $result->paymentUrl,
        ], 201);
    }
}

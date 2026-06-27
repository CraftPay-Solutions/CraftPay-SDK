<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Http\Middleware;

use CraftPay\Sdk\Gateway\Support\SignatureHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateCraftPayRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredKey = config('craftpay.gateway.api_key', '');

        
        $bearerToken = $request->bearerToken();

        if (!$bearerToken || !hash_equals($configuredKey, $bearerToken)) {
            return response()->json(['error' => 'unauthorized', 'message' => 'Nieprawidłowy klucz API.'], 401);
        }

        
        $orderId   = (string) $request->input('order_id', '');
        $amount    = (string) $request->input('amount', '');
        $notifyUrl = (string) $request->input('notify_url', '');
        $signature = (string) $request->input('signature', '');

        if (!$orderId || !$amount || !$notifyUrl || !$signature) {
            return response()->json(['error' => 'bad_request', 'message' => 'Brakuje wymaganych pól.'], 400);
        }

        $expected = SignatureHelper::forCreateRequest($configuredKey, $orderId, $amount, $notifyUrl);

        if (!SignatureHelper::verify($expected, $signature)) {
            return response()->json(['error' => 'invalid_signature', 'message' => 'Nieprawidłowy podpis żądania.'], 403);
        }

        $request->attributes->set('craftpay_api_key', $bearerToken);

        return $next($request);
    }
}
